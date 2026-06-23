# Laundry REST API Documentation

Dokumentasi resmi untuk REST API aplikasi LaundryKu. Semua endpoint mengembalikan format response standar JSON.

---

## Standar Response JSON
Semua respons API dikembalikan menggunakan format terstruktur berikut:

**Success Response (200 OK / 201 Created):**
```json
{
  "success": true,
  "message": "Pesan deskripsi sukses.",
  "data": { ... }
}
```

**Error Response (400 Bad Request / 401 Unauthorized / 403 Forbidden / 404 Not Found / 422 Unprocessable Content):**
```json
{
  "success": false,
  "message": "Pesan deskripsi kesalahan.",
  "data": null
}
```

---

## Daftar Endpoint & Fitur

### 1. Authentication (Otentikasi)
Seluruh endpoint otentikasi dapat diakses secara langsung (`/api/login`, `/api/register`) maupun melalui versi `/api/v1/...`.

#### A. Login User
* **Endpoint**: `POST /api/login` (atau `POST /api/v1/login`)
* **Otentikasi**: Public (Tidak butuh token)
* **Request Header**:
  * `Accept: application/json`
  * `Content-Type: application/json`
* **Request Body (JSON)**:
  ```json
  {
    "email": "customer@example.com",
    "password": "password",
    "device_name": "iPhone 15 Pro"
  }
  ```
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Login berhasil.",
    "data": {
      "token": "1|laravel_sanctum_token_goes_here...",
      "token_type": "Bearer",
      "expires_in": 2592000,
      "user": {
        "id": 2,
        "name": "Jane Customer",
        "email": "customer@example.com",
        "phone": "08123456789",
        "role": "customer",
        "created_at": "2026-06-23T07:00:00+07:00",
        "profile": {
          "customer_id": 1,
          "address": "Jl. Merdeka No. 45"
        }
      }
    }
  }
  ```

#### B. Register Customer Baru
* **Endpoint**: `POST /api/register` (atau `POST /api/v1/register`)
* **Otentikasi**: Public
* **Request Body (JSON)**:
  ```json
  {
    "name": "John Customer",
    "email": "john@example.com",
    "phone": "08987654321",
    "address": "Jl. Sudirman No. 12",
    "password": "password123",
    "password_confirmation": "password123"
  }
  ```
* **Response (201 Created)**:
  ```json
  {
    "success": true,
    "message": "Registrasi berhasil.",
    "data": {
      "token": "2|laravel_sanctum_token_goes_here...",
      "token_type": "Bearer",
      "expires_in": 2592000,
      "user": {
        "id": 3,
        "name": "John Customer",
        "email": "john@example.com",
        "phone": "08987654321",
        "role": "customer",
        "created_at": "2026-06-23T07:05:00+07:00",
        "profile": {
          "customer_id": 2,
          "address": "Jl. Sudirman No. 12"
        }
      }
    }
  }
  ```

#### C. Logout User
* **Endpoint**: `POST /api/logout` (atau `POST /api/v1/logout`)
* **Otentikasi**: Protected (Butuh token Sanctum)
* **Request Header**:
  * `Authorization: Bearer <TOKEN>`
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Logout berhasil. Token telah dihapus.",
    "data": null
  }
  ```

---

### 2. Customer (Pelanggan)

#### A. List Semua Customer
* **Endpoint**: `GET /api/customers` (atau `GET /api/v1/customers`)
* **Otentikasi**: Protected (Hanya Admin / Employee)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Daftar customer berhasil diambil.",
    "data": [
      {
        "id": 1,
        "user_id": 2,
        "name": "Jane Customer",
        "email": "customer@example.com",
        "phone": "08123456789",
        "address": "Jl. Merdeka No. 45"
      }
    ]
  }
  ```

#### B. Detail Customer
* **Endpoint**: `GET /api/customers/{id}` (atau `GET /api/v1/customers/{id}`)
* **Otentikasi**: Protected (Customer hanya boleh melihat datanya sendiri. Admin/Employee bebas melihat siapa saja)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Detail customer berhasil diambil.",
    "data": {
      "id": 1,
      "user_id": 2,
      "name": "Jane Customer",
      "email": "customer@example.com",
      "phone": "08123456789",
      "address": "Jl. Merdeka No. 45"
    }
  }
  ```

#### C. Update Profil / Alamat Customer
* **Endpoint**: `PUT /api/customers/{id}` (atau `PUT /api/v1/customers/{id}`)
* **Otentikasi**: Protected (Customer hanya boleh memperbarui datanya sendiri. Admin/Employee bebas)
* **Request Body (JSON)**:
  ```json
  {
    "name": "Jane Customer Updated",
    "email": "customer_new@example.com",
    "phone": "081234567890",
    "address": "Jl. Kebon Jeruk Baru No. 10"
  }
  ```
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Profil customer berhasil diperbarui.",
    "data": {
      "id": 1,
      "user_id": 2,
      "name": "Jane Customer Updated",
      "email": "customer_new@example.com",
      "phone": "081234567890",
      "address": "Jl. Kebon Jeruk Baru No. 10"
    }
  }
  ```

---

### 3. Service (Layanan Laundry)

#### A. List Layanan Aktif
* **Endpoint**: `GET /api/services` (atau `GET /api/v1/services`)
* **Otentikasi**: Public (Untuk pelanggan/pengunjung web)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Daftar layanan berhasil diambil.",
    "data": [
      {
        "id": 1,
        "service_name": "Cuci Kiloan",
        "price": 6000,
        "estimated_days": 2,
        "is_active": true,
        "description": "Cuci bersih lipat wangi hitungan per kilo."
      }
    ]
  }
  ```

#### B. Detail Layanan
* **Endpoint**: `GET /api/services/{id}` (atau `GET /api/v1/services/{id}`)
* **Otentikasi**: Public
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Detail layanan berhasil diambil.",
    "data": {
      "id": 1,
      "service_name": "Cuci Kiloan",
      "price": 6000,
      "estimated_days": 2,
      "is_active": true,
      "description": "Cuci bersih lipat wangi hitungan per kilo."
    }
  }
  ```

---

### 4. Order (Pesanan Laundry)

#### A. List Semua Order
* **Endpoint**: `GET /api/orders` (atau `GET /api/v1/orders`)
* **Otentikasi**: Protected (Customer hanya mendapatkan daftar pesanannya sendiri. Admin/Employee mendapat semua pesanan)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Daftar pesanan berhasil diambil.",
    "data": [
      {
        "id": 1,
        "order_code": "LDR-20260623-0001",
        "customer_id": 1,
        "service_id": 1,
        "weight": "2.00",
        "total_pieces": 5,
        "pickup_date": "2026-06-23",
        "address": "Jl. Merdeka No. 45",
        "subtotal": "12000.00",
        "delivery_fee": "5000.00",
        "total": "17000.00",
        "status": "pending",
        "payment_status": "unpaid",
        "payment_type": "prepaid",
        "created_at": "2026-06-23T07:10:00+07:00"
      }
    ]
  }
  ```

#### B. Detail Order (dengan Relasi)
* **Endpoint**: `GET /api/orders/{id}` (atau `GET /api/v1/orders/{id}`)
* **Otentikasi**: Protected (Customer hanya boleh melihat order miliknya sendiri)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Detail pesanan berhasil diambil.",
    "data": {
      "id": 1,
      "order_code": "LDR-20260623-0001",
      "customer": {
        "id": 1,
        "name": "Jane Customer"
      },
      "service": {
        "id": 1,
        "service_name": "Cuci Kiloan",
        "price": 6000
      },
      "weight": "2.00",
      "total_pieces": 5,
      "pickup_date": "2026-06-23",
      "address": "Jl. Merdeka No. 45",
      "note": "Jangan campur pakaian putih",
      "subtotal": "12000.00",
      "delivery_fee": "5000.00",
      "total": "17000.00",
      "status": "pending",
      "payment_status": "unpaid",
      "payment_type": "prepaid",
      "payment": null,
      "status_history": [
        {
          "process_status": "pending",
          "notes": "Pesanan dibuat",
          "updated_at": "2026-06-23T07:10:00+07:00"
        }
      ]
    }
  }
  ```

#### C. Buat Order Baru (Hitung Otomatis & Kirim WhatsApp)
* **Endpoint**: `POST /api/orders` (atau `POST /api/v1/orders`)
* **Otentikasi**: Protected
* **Request Body (JSON)**:
  ```json
  {
    "service_id": 1,
    "weight": 2.5,
    "total_pieces": 6,
    "pickup_date": "2026-06-24",
    "address": "Jl. Merdeka No. 45",
    "note": "Pakaian disetrika rapi",
    "payment_type": "prepaid"
  }
  ```
  *(Sistem otomatis menghitung subtotal dan total berdasarkan harga layanan & berat)*
* **Response (201 Created)**:
  ```json
  {
    "success": true,
    "message": "Pesanan berhasil dibuat.",
    "data": {
      "id": 2,
      "order_code": "LDR-20260623-0002",
      "customer_id": 1,
      "service_id": 1,
      "weight": 2.5,
      "total_pieces": 6,
      "pickup_date": "2026-06-24",
      "address": "Jl. Merdeka No. 45",
      "note": "Pakaian disetrika rapi",
      "subtotal": 15000,
      "delivery_fee": 5000,
      "total": 20000,
      "status": "pending",
      "payment_status": "unpaid",
      "payment_type": "prepaid"
    }
  }
  ```

#### D. Update Order
* **Endpoint**: `PUT /api/orders/{id}` (atau `PUT /api/v1/orders/{id}`)
* **Otentikasi**: Protected
* **Aturan Otorisasi**:
  * **Customer**: Hanya dapat mengedit kolom `weight`, `total_pieces`, `pickup_date`, `address`, `note` apabila status order masih `pending` atau `waiting_payment`.
  * **Admin/Employee**: Dapat mengupdate kolom `status` laundry dan `payment_status`.
* **Request Body (JSON - Admin/Employee)**:
  ```json
  {
    "status": "washing",
    "payment_status": "pending"
  }
  ```
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Pesanan berhasil diperbarui.",
    "data": {
      "id": 2,
      "status": "washing",
      "payment_status": "pending"
    }
  }
  ```

#### E. Batalkan / Hapus Order
* **Endpoint**: `DELETE /api/orders/{id}` (atau `PUT /api/v1/orders/{id}`)
* **Otentikasi**: Protected (Customer hanya dapat membatalkan jika status order masih `pending` atau `waiting_payment`. Admin/Employee bisa kapan saja)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Pesanan berhasil dihapus/dibatalkan.",
    "data": null
  }
  ```

---

### 5. Payment (Pembayaran & Midtrans Integration)

#### A. Unggah Bukti Pembayaran Manual (Laravel Storage)
* **Endpoint**: `POST /api/payments/upload` (atau `POST /api/v1/payments/upload`)
* **Otentikasi**: Protected (Customer hanya boleh mengupload bukti untuk pesanan miliknya)
* **Request Body (Multipart Form-Data)**:
  * `order_id`: (Integer, required)
  * `payment_method`: (String, required - `cash`, `bank_transfer`, `qris`, `ewallet`)
  * `proof_of_payment`: (File Image, required - jpg, jpeg, png, webp, maks 2MB)
* **Response (201 Created / 200 OK)**:
  ```json
  {
    "success": true,
    "message": "Bukti pembayaran berhasil diunggah.",
    "data": {
      "id": 1,
      "order_id": 2,
      "payment_method": "bank_transfer",
      "amount": 20000,
      "proof_image": "http://localhost:8000/storage/payment-proofs/proof_2_1782172075.png",
      "payment_status": "pending",
      "order": {
        "order_code": "LDR-20260623-0002",
        "payment_type": "prepaid"
      }
    }
  }
  ```

#### B. Detail Pembayaran
* **Endpoint**: `GET /api/payments/{id}` (atau `GET /api/v1/payments/{id}`)
* **Otentikasi**: Protected (Customer hanya dapat melihat pembayaran atas order miliknya sendiri)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Detail pembayaran berhasil diambil.",
    "data": {
      "id": 1,
      "order_id": 2,
      "payment_method": "bank_transfer",
      "amount": 20000,
      "proof_image": "http://localhost:8000/storage/payment-proofs/proof_2_1782172075.png",
      "payment_status": "pending",
      "order": {
        "order_code": "LDR-20260623-0002",
        "payment_type": "prepaid"
      }
    }
  }
  ```

#### C. Checkout Midtrans (Generate Snap Token)
* **Endpoint**: `POST /api/payments/midtrans/checkout` (atau `POST /api/v1/payments/midtrans/checkout`)
* **Otentikasi**: Protected (Mendapatkan snap token untuk memicu UI pop-up/redirect Midtrans)
* **Request Body (JSON)**:
  ```json
  {
    "order_id": 2
  }
  ```
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Token Snap Midtrans berhasil dibuat.",
    "data": {
      "snap_token": "dummy-snap-token-1234",
      "redirect_url": "https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy-snap-token-1234",
      "order_code": "LDR-20260623-0002",
      "payment_type": "prepaid",
      "payment_status": "pending",
      "gross_amount": 20000
    }
  }
  ```

#### D. Webhook Callback Midtrans (Proses Otomatis & Aman)
* **Endpoint**: `POST /api/midtrans/callback` (atau `/api/payments/midtrans/callback`, `/api/v1/midtrans/callback`)
* **Otentikasi**: Public (Bebas CSRF, diverifikasi menggunakan SHA512 signature key + Server Key)
* **Request Body (JSON dari Midtrans)**:
  ```json
  {
    "order_id": "LDR-20260623-0002-1782172215",
    "status_code": "200",
    "gross_amount": "20000.00",
    "signature_key": "sha512_generated_signature_goes_here...",
    "transaction_status": "settlement",
    "payment_type": "qris",
    "transaction_id": "midtrans-internal-uuid-goes-here"
  }
  ```
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Callback Midtrans berhasil diproses."
  }
  ```

---

### 6. Tracking (Pelacakan Laundry)

#### A. Pelacakan Sejarah Status Laundry
* **Endpoint**: `GET /api/orders/{id}/tracking` (atau `GET /api/v1/orders/{id}/tracking`)
* **Otentikasi**: Protected (Customer hanya boleh melihat sejarah laundry miliknya sendiri)
* **Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Data pelacakan laundry berhasil diambil.",
    "data": {
      "status_saat_ini": "washing",
      "status_saat_ini_label": "🫧 Sedang Dicuci",
      "tanggal_update": "2026-06-23 07:15:30",
      "pegawai_yang_mengubah": "System / Admin",
      "riwayat_status": [
        {
          "status": "washing",
          "status_label": "🫧 Sedang Dicuci",
          "catatan": "Status laundry diperbarui ke washing.",
          "diubah_oleh": "System / Admin",
          "tanggal": "2026-06-23 07:15:30"
        },
        {
          "status": "pending",
          "status_label": "📦 Pesanan Diterima",
          "catatan": "Pesanan laundry dibuat.",
          "diubah_oleh": "Jane Customer",
          "tanggal": "2026-06-23 07:10:00"
        }
      ]
    }
  }
  ```
