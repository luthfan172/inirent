<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Snap extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pemesanan_model');
        $this->load->model('Mobil_model');
        $this->load->model('Pembayaran_model');
        $this->load->config('midtrans');

        // Initialize Midtrans
        \Midtrans\Config::$serverKey = $this->config->item('midtrans_server_key');
        \Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');
        \Midtrans\Config::$isSanitized = $this->config->item('midtrans_sanitize');
        \Midtrans\Config::$is3ds = $this->config->item('midtrans_3ds');
    }

    public function token($id_pemesanan) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id_pemesanan);
        
        if (!$booking) {
            echo "Booking tidak ditemukan";
            return;
        }

        $car = $this->Mobil_model->get_mobil_by_id($booking->id_mobil);

        // Transaction details
        $transaction_details = array(
            'order_id' => $booking->id_pemesanan . '-' . time(), // Unique order id for Midtrans
            'gross_amount' => (int)$booking->total_harga,
        );

        // Item details
        $item_details = array(
            array(
                'id' => $booking->id_mobil,
                'price' => (int)$booking->total_harga,
                'quantity' => 1,
                'name' => "Sewa Mobil: " . $car->nama_mobil
            )
        );

        // Customer details
        $customer_details = array(
            'first_name'    => $this->session->userdata('customer_name'),
            'email'         => $this->session->userdata('customer_email'),
        );

        $transaction = array(
            'transaction_details' => $transaction_details,
            'item_details' => $item_details,
            'customer_details' => $customer_details
        );

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction);
            
            // Simpan snap_token dan order_id_midtrans ke database
            $payment_exists = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);
            if ($payment_exists) {
                $this->Pembayaran_model->update_pembayaran($payment_exists->id_pembayaran, [
                    'snap_token' => $snapToken,
                    'id_transaksi' => $transaction_details['order_id'] // Simpan order_id midtrans
                ]);
            } else {
                $this->Pembayaran_model->add_pembayaran([
                    'id_pemesanan' => $id_pemesanan,
                    'snap_token' => $snapToken,
                    'id_transaksi' => $transaction_details['order_id'],
                    'jumlah_bayar' => $booking->total_harga,
                    'status' => 'Pending'
                ]);
            }

            echo $snapToken;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    public function token_fine($id_pemesanan) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id_pemesanan);

        if (!$booking) {
            echo "Booking tidak ditemukan";
            return;
        }

        // Pastikan ada denda yang perlu dibayar
        if ($booking->denda_telat <= 0) {
            echo "Tidak ada denda yang perlu dibayar";
            return;
        }

        $car = $this->Mobil_model->get_mobil_by_id($booking->id_mobil);

        // Transaction details untuk denda
        $transaction_details = array(
            'order_id' => 'FINE-' . $booking->id_pemesanan . '-' . time(), // Unique order id untuk denda
            'gross_amount' => (int)$booking->denda_telat,
        );

        // Item details untuk denda
        $item_details = array(
            array(
                'id' => 'FINE-' . $booking->id_pemesanan,
                'price' => (int)$booking->denda_telat,
                'quantity' => 1,
                'name' => "Denda Keterlambatan: " . $car->nama_mobil
            )
        );

        // Customer details
        $customer_details = array(
            'first_name'    => $this->session->userdata('customer_name'),
            'email'         => $this->session->userdata('customer_email'),
        );

        $transaction = array(
            'transaction_details' => $transaction_details,
            'item_details' => $item_details,
            'customer_details' => $customer_details
        );

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction);

            // Simpan snap_token untuk pembayaran denda
            $payment_exists = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);
            if ($payment_exists) {
                $this->Pembayaran_model->update_pembayaran($payment_exists->id_pembayaran, [
                    'snap_token_fine' => $snapToken,
                    'id_transaksi_fine' => $transaction_details['order_id']
                ]);
            } else {
                $this->Pembayaran_model->add_pembayaran([
                    'id_pemesanan' => $id_pemesanan,
                    'snap_token_fine' => $snapToken,
                    'id_transaksi_fine' => $transaction_details['order_id'],
                    'jumlah_bayar' => $booking->denda_telat,
                    'status' => 'Pending'
                ]);
            }

            echo $snapToken;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    public function token_extend($id_pemesanan) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id_pemesanan);

        if (!$booking) {
            echo "Booking tidak ditemukan";
            return;
        }

        // Ambil data perpanjangan dari parameter GET
        $paket = $this->input->get('paket');
        if (!$paket) {
            echo "Paket perpanjangan tidak ditemukan";
            return;
        }

        // Hitung biaya perpanjangan
        $tambahan_harga = ($paket == 'Setengah Hari') ? $booking->harga_sewa * 0.5 : $booking->harga_sewa;

        $car = $this->Mobil_model->get_mobil_by_id($booking->id_mobil);

        // Transaction details untuk perpanjangan saja
        $paket_code = ($paket == 'Setengah Hari') ? '12H' : '24H';
        $transaction_details = array(
            'order_id' => 'EXTEND-' . $paket_code . '-' . $booking->id_pemesanan . '-' . time(),
            'gross_amount' => (int)$tambahan_harga,
        );

        // Item details
        $item_details = array(
            array(
                'id' => 'EXTEND-' . $booking->id_pemesanan,
                'price' => (int)$tambahan_harga,
                'quantity' => 1,
                'name' => "Perpanjangan Sewa " . $paket . ": " . $car->nama_mobil
            )
        );

        // Customer details
        $customer_details = array(
            'first_name'    => $this->session->userdata('customer_name'),
            'email'         => $this->session->userdata('customer_email'),
        );

        $transaction = array(
            'transaction_details' => $transaction_details,
            'item_details' => $item_details,
            'customer_details' => $customer_details
        );

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction);

            // Simpan snap_token untuk pembayaran perpanjangan
            $payment_exists = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);
            if ($payment_exists) {
                $this->Pembayaran_model->update_pembayaran($payment_exists->id_pembayaran, [
                    'snap_token' => $snapToken,
                    'id_transaksi' => $transaction_details['order_id']
                ]);
            } else {
                $this->Pembayaran_model->add_pembayaran([
                    'id_pemesanan' => $id_pemesanan,
                    'snap_token' => $snapToken,
                    'id_transaksi' => $transaction_details['order_id'],
                    'jumlah_bayar' => $tambahan_harga,
                    'status' => 'Pending'
                ]);
            }

            echo $snapToken;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    public function token_extend_fine($id_pemesanan) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id_pemesanan);

        if (!$booking) {
            echo "Booking tidak ditemukan";
            return;
        }

        // Ambil data perpanjangan dari session atau parameter
        $paket = $this->input->get('paket');
        if (!$paket) {
            echo "Paket perpanjangan tidak ditemukan";
            return;
        }

        // Hitung biaya perpanjangan
        $tambahan_harga = ($paket == 'Setengah Hari') ? $booking->harga_sewa * 0.5 : $booking->harga_sewa;
        $total_pembayaran = $tambahan_harga + $booking->denda_telat;

        $car = $this->Mobil_model->get_mobil_by_id($booking->id_mobil);

        // Transaction details untuk perpanjangan + denda
        $paket_code = ($paket == 'Setengah Hari') ? '12H' : '24H';
        $transaction_details = array(
            'order_id' => 'EXTEND-' . $paket_code . '-FINE-' . $booking->id_pemesanan . '-' . time(),
            'gross_amount' => (int)$total_pembayaran,
        );

        // Item details
        $item_details = array(
            array(
                'id' => 'EXTEND-' . $booking->id_pemesanan,
                'price' => (int)$tambahan_harga,
                'quantity' => 1,
                'name' => "Perpanjangan Sewa " . $paket . ": " . $car->nama_mobil
            )
        );

        if ($booking->denda_telat > 0) {
            $item_details[] = array(
                'id' => 'FINE-' . $booking->id_pemesanan,
                'price' => (int)$booking->denda_telat,
                'quantity' => 1,
                'name' => "Denda Keterlambatan: " . $car->nama_mobil
            );
        }

        // Customer details
        $customer_details = array(
            'first_name'    => $this->session->userdata('customer_name'),
            'email'         => $this->session->userdata('customer_email'),
        );

        $transaction = array(
            'transaction_details' => $transaction_details,
            'item_details' => $item_details,
            'customer_details' => $customer_details
        );

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction);

            // Simpan snap_token untuk pembayaran perpanjangan + denda
            $payment_exists = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);
            if ($payment_exists) {
                $this->Pembayaran_model->update_pembayaran($payment_exists->id_pembayaran, [
                    'snap_token_extend_fine' => $snapToken,
                    'id_transaksi_extend_fine' => $transaction_details['order_id']
                ]);
            } else {
                $this->Pembayaran_model->add_pembayaran([
                    'id_pemesanan' => $id_pemesanan,
                    'snap_token_extend_fine' => $snapToken,
                    'id_transaksi_extend_fine' => $transaction_details['order_id'],
                    'jumlah_bayar' => $total_pembayaran,
                    'status' => 'Pending'
                ]);
            }

            echo $snapToken;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Webhook Notification dari Midtrans
     * Ini yang akan mengubah status database secara OTOMATIS
     */
    public function notification() {
        $notif = new \Midtrans\Notification();

        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $order_id_full = $notif->order_id;
        $parts = explode('-', $order_id_full);
        $order_id = $parts[0]; // Ambil ID asli sebelum tanda '-'
        $fraud = $notif->fraud_status;

        // Tentukan tipe pembayaran berdasarkan order_id
        $is_fine_payment = strpos($order_id_full, 'FINE') !== false && strpos($order_id_full, 'EXTEND') === false;
        $is_extend_payment = strpos($order_id_full, 'EXTEND') !== false && strpos($order_id_full, 'FINE') === false;
        $is_extend_fine_payment = strpos($order_id_full, 'EXTEND') !== false && strpos($order_id_full, 'FINE') !== false;

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $status = 'Challenge by FDS';
                } else {
                    $status = 'Success';
                }
            }
        } else if ($transaction == 'settlement') {
            $status = 'Success';
        } else if ($transaction == 'pending') {
            $status = 'Pending';
        } else if ($transaction == 'deny') {
            $status = 'Denied';
        } else if ($transaction == 'expire') {
            $status = 'Expired';
        } else if ($transaction == 'cancel') {
            $status = 'Cancelled';
        }

        // Update database sesuai status dari Midtrans
        if ($status == 'Success') {
            if ($is_fine_payment) {
                // Pembayaran denda saja
                $this->Pemesanan_model->update_pemesanan($order_id, [
                    'denda' => 0,
                    'status_pemesanan' => 'Aktif'
                ]);

                // Update pembayaran denda
                $this->Pembayaran_model->update_by_pemesanan($order_id, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type,
                    'id_transaksi_fine' => $notif->transaction_id
                ]);

            } elseif ($is_extend_payment) {
                // Pembayaran perpanjangan saja
                $booking = $this->Pemesanan_model->get_pemesanan_by_id($order_id);

                // Hitung tambahan waktu berdasarkan order_id
                $current_end = new DateTime($booking->tanggal_selesai);
                $new_end = clone $current_end;

                // Deteksi paket dari order_id (EXTEND-12H atau EXTEND-24H)
                if (strpos($order_id_full, '12H') !== false) {
                    $new_end->modify('+12 hours');
                    $tambahan_harga = $booking->harga_sewa * 0.5;
                } elseif (strpos($order_id_full, '24H') !== false) {
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                } else {
                    // Default 24 jam jika tidak terdeteksi
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                }

                $new_end_str = $new_end->format('Y-m-d H:i:s');

                $this->Pemesanan_model->update_pemesanan($order_id, [
                    'tanggal_selesai' => $new_end_str,
                    'total_harga' => $booking->total_harga + $tambahan_harga,
                    'status_pemesanan' => 'Aktif'
                ]);

                // Update pembayaran perpanjangan
                $this->Pembayaran_model->update_by_pemesanan($order_id, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type,
                    'id_transaksi' => $notif->transaction_id
                ]);

            } elseif ($is_extend_fine_payment) {
                // Pembayaran perpanjangan + denda
                $booking = $this->Pemesanan_model->get_pemesanan_by_id($order_id);

                // Hitung tambahan waktu berdasarkan order_id
                $current_end = new DateTime($booking->tanggal_selesai);
                $new_end = clone $current_end;

                // Deteksi paket dari order_id (EXTEND-12H atau EXTEND-24H)
                if (strpos($order_id_full, '12H') !== false) {
                    $new_end->modify('+12 hours');
                    $tambahan_harga = $booking->harga_sewa * 0.5;
                } elseif (strpos($order_id_full, '24H') !== false) {
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                } else {
                    // Default 24 jam jika tidak terdeteksi
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                }

                $new_end_str = $new_end->format('Y-m-d H:i:s');

                $this->Pemesanan_model->update_pemesanan($order_id, [
                    'tanggal_selesai' => $new_end_str,
                    'total_harga' => $booking->total_harga + $tambahan_harga,
                    'denda' => 0,
                    'status_pemesanan' => 'Aktif'
                ]);

                // Update pembayaran perpanjangan + denda
                $this->Pembayaran_model->update_by_pemesanan($order_id, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type,
                    'id_transaksi_extend_fine' => $notif->transaction_id
                ]);

            } else {
                // Pembayaran sewa normal
                $this->Pemesanan_model->update_pemesanan($order_id, ['status_pemesanan' => 'Lunas']);

                $this->Pembayaran_model->update_by_pemesanan($order_id, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type,
                    'id_transaksi' => $notif->transaction_id
                ]);

                // Update status mobil
                $booking = $this->Pemesanan_model->get_pemesanan_by_id($order_id);
                $this->Mobil_model->update_status($booking->id_mobil, 'Disewa');
            }
        } elseif (in_array($status, ['Denied', 'Expired', 'Cancelled'])) {
            if ($is_fine_payment || $is_extend_payment || $is_extend_fine_payment) {
                // Update status pembayaran gagal (denda atau perpanjangan)
                $this->Pembayaran_model->update_by_pemesanan($order_id, [
                    'status' => 'Failed'
                ]);
            } else {
                // Pembayaran sewa normal gagal
                $this->Pemesanan_model->update_pemesanan($order_id, ['status_pemesanan' => 'Dibatalkan']);
                $this->Pembayaran_model->update_by_pemesanan($order_id, [
                    'status' => 'Failed'
                ]);
            }
        }
    }

    /**
     * Cek Status Transaksi Manual (Untuk Localhost yang tidak bisa Webhook)
     */
    public function status($id_pemesanan) {
        $payment = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);
        
        if (!$payment || !$payment->id_transaksi) {
            $this->session->set_flashdata('error', 'Data transaksi Midtrans tidak ditemukan');
            redirect('user/profile/orders');
            return;
        }

        try {
            $notif = \Midtrans\Transaction::status($payment->id_transaksi);
            
            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $order_id_full = $notif->order_id;
            $parts = explode('-', $order_id_full);
            $order_id = $parts[0];
            
            $status = 'Pending';
            if ($transaction == 'settlement' || $transaction == 'capture') {
                $status = 'Success';
            } else if ($transaction == 'pending') {
                $status = 'Pending';
            } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                $status = 'Failed';
            }

            if ($status == 'Success') {
                // Update Pemesanan
                $this->Pemesanan_model->update_pemesanan($order_id, ['status_pemesanan' => 'Lunas']);
                
                // Update Pembayaran
                $this->Pembayaran_model->update_pembayaran($payment->id_pembayaran, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type
                ]);

                // Update Mobil
                $booking = $this->Pemesanan_model->get_pemesanan_by_id($order_id);
                $this->Mobil_model->update_status($booking->id_mobil, 'Disewa');

                $this->session->set_flashdata('success', 'Pembayaran Terdeteksi Berhasil! Status telah diperbarui.');
            } else if ($status == 'Failed') {
                $this->Pemesanan_model->update_pemesanan($order_id, ['status_pemesanan' => 'Dibatalkan']);
                $this->Pembayaran_model->update_pembayaran($payment->id_pembayaran, ['status' => 'Failed']);
                $this->session->set_flashdata('error', 'Transaksi Gagal atau Expired.');
            } else {
                $this->session->set_flashdata('warning', 'Transaksi masih dalam status Pending (Belum dibayar).');
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Gagal cek ke Midtrans: ' . $e->getMessage());
        }

        redirect('user/profile/orders');
    }

    /**
     * Cek Status Pembayaran Perpanjangan Manual (Untuk Localhost yang tidak bisa Webhook)
     */
    public function status_extend($id_pemesanan) {
        $payment = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);

        if (!$payment || !$payment->id_transaksi) {
            $this->session->set_flashdata('error', 'Data transaksi perpanjangan Midtrans tidak ditemukan');
            redirect('user/profile/orders');
            return;
        }

        try {
            $notif = \Midtrans\Transaction::status($payment->id_transaksi);

            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;

            $status = 'Pending';
            if ($transaction == 'settlement' || $transaction == 'capture') {
                $status = 'Success';
            } else if ($transaction == 'pending') {
                $status = 'Pending';
            } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                $status = 'Failed';
            }

            if ($status == 'Success') {
                // Update Pemesanan - perpanjangan saja
                $booking = $this->Pemesanan_model->get_pemesanan_by_id($id_pemesanan);

                // Hitung tambahan waktu berdasarkan id_transaksi
                $current_end = new DateTime($booking->tanggal_selesai);
                $new_end = clone $current_end;

                // Deteksi paket dari id_transaksi
                if (strpos($payment->id_transaksi, '12H') !== false) {
                    $new_end->modify('+12 hours');
                    $tambahan_harga = $booking->harga_sewa * 0.5;
                } elseif (strpos($payment->id_transaksi, '24H') !== false) {
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                } else {
                    // Default 24 jam
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                }

                $new_end_str = $new_end->format('Y-m-d H:i:s');

                $this->Pemesanan_model->update_pemesanan($id_pemesanan, [
                    'tanggal_selesai' => $new_end_str,
                    'total_harga' => $booking->total_harga + $tambahan_harga,
                    'status_pemesanan' => 'Aktif'
                ]);

                // Update Pembayaran
                $this->Pembayaran_model->update_by_pemesanan($id_pemesanan, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type
                ]);

                $this->session->set_flashdata('success', 'Pembayaran perpanjangan berhasil! Status telah diperbarui.');
            } else if ($status == 'Failed') {
                $this->Pembayaran_model->update_by_pemesanan($id_pemesanan, ['status' => 'Failed']);
                $this->session->set_flashdata('error', 'Pembayaran perpanjangan gagal atau expired.');
            } else {
                $this->session->set_flashdata('warning', 'Pembayaran perpanjangan masih dalam status Pending.');
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Gagal cek ke Midtrans: ' . $e->getMessage());
        }

        redirect('user/profile/orders');
    }

    /**
     * Cek Status Pembayaran Denda Manual (Untuk Localhost yang tidak bisa Webhook)
     */
    public function status_fine($id_pemesanan) {
        $payment = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);

        if (!$payment || !$payment->id_transaksi_fine) {
            $this->session->set_flashdata('error', 'Data transaksi denda Midtrans tidak ditemukan');
            redirect('user/profile/orders');
            return;
        }

        try {
            $notif = \Midtrans\Transaction::status($payment->id_transaksi_fine);

            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;

            $status = 'Pending';
            if ($transaction == 'settlement' || $transaction == 'capture') {
                $status = 'Success';
            } else if ($transaction == 'pending') {
                $status = 'Pending';
            } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                $status = 'Failed';
            }

            if ($status == 'Success') {
                // Update Pemesanan - reset denda
                $this->Pemesanan_model->update_pemesanan($id_pemesanan, [
                    'denda' => 0,
                    'status_pemesanan' => 'Aktif'
                ]);

                // Update Pembayaran
                $this->Pembayaran_model->update_by_pemesanan($id_pemesanan, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type
                ]);

                $this->session->set_flashdata('success', 'Pembayaran denda berhasil! Status telah diperbarui.');
            } else if ($status == 'Failed') {
                $this->Pembayaran_model->update_by_pemesanan($id_pemesanan, ['status' => 'Failed']);
                $this->session->set_flashdata('error', 'Pembayaran denda gagal atau expired.');
            } else {
                $this->session->set_flashdata('warning', 'Pembayaran denda masih dalam status Pending.');
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Gagal cek ke Midtrans: ' . $e->getMessage());
        }

        redirect('user/profile/orders');
    }

    /**
     * Cek Status Pembayaran Perpanjangan + Denda Manual (Untuk Localhost yang tidak bisa Webhook)
     */
    public function status_extend_fine($id_pemesanan) {
        $payment = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id_pemesanan);

        if (!$payment || !$payment->id_transaksi_extend_fine) {
            $this->session->set_flashdata('error', 'Data transaksi perpanjangan + denda Midtrans tidak ditemukan');
            redirect('user/profile/orders');
            return;
        }

        try {
            $notif = \Midtrans\Transaction::status($payment->id_transaksi_extend_fine);

            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;

            $status = 'Pending';
            if ($transaction == 'settlement' || $transaction == 'capture') {
                $status = 'Success';
            } else if ($transaction == 'pending') {
                $status = 'Pending';
            } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                $status = 'Failed';
            }

            if ($status == 'Success') {
                // Update Pemesanan - perpanjangan + reset denda
                $booking = $this->Pemesanan_model->get_pemesanan_by_id($id_pemesanan);

                // Hitung tambahan waktu berdasarkan id_transaksi
                $current_end = new DateTime($booking->tanggal_selesai);
                $new_end = clone $current_end;

                // Deteksi paket dari id_transaksi
                if (strpos($payment->id_transaksi_extend_fine, '12H') !== false) {
                    $new_end->modify('+12 hours');
                    $tambahan_harga = $booking->harga_sewa * 0.5;
                } elseif (strpos($payment->id_transaksi_extend_fine, '24H') !== false) {
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                } else {
                    // Default 24 jam
                    $new_end->modify('+24 hours');
                    $tambahan_harga = $booking->harga_sewa;
                }

                $new_end_str = $new_end->format('Y-m-d H:i:s');

                $this->Pemesanan_model->update_pemesanan($id_pemesanan, [
                    'tanggal_selesai' => $new_end_str,
                    'total_harga' => $booking->total_harga + $tambahan_harga,
                    'denda' => 0,
                    'status_pemesanan' => 'Aktif'
                ]);

                // Update Pembayaran
                $this->Pembayaran_model->update_by_pemesanan($id_pemesanan, [
                    'status' => 'Success',
                    'tanggal_bayar' => date('Y-m-d H:i:s'),
                    'payment_type' => $type
                ]);

                $this->session->set_flashdata('success', 'Pembayaran perpanjangan + denda berhasil! Status telah diperbarui.');
            } else if ($status == 'Failed') {
                $this->Pembayaran_model->update_by_pemesanan($id_pemesanan, ['status' => 'Failed']);
                $this->session->set_flashdata('error', 'Pembayaran perpanjangan + denda gagal atau expired.');
            } else {
                $this->session->set_flashdata('warning', 'Pembayaran perpanjangan + denda masih dalam status Pending.');
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Gagal cek ke Midtrans: ' . $e->getMessage());
        }

        redirect('user/profile/orders');
    }
}
