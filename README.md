System
======

- ~~setting 3 roles superuser,admin,peserta di startup~~


Superuser
=========
- ~~pertama aplikasi dijalankan harus sudah ada user superuser~~
- ~~saat pertama kali dajalankan,superuser login dengan password superuser~~
- superuser bisa create admin user
- superuser bisa update admin user
- superuser bisa delete admin user
- superuser bisa list admin user

Admin
=====


Peserta
=======


#BUG
====

- #1 ~~saat gagal autentifikasi, laravel sistem otomatis redirect ke route login~~
- #2 saat pake dua akun aplikasi,pastikan guard sesuai dengan konfigurasi
     - sanctum ['web','peserta']
     - fortify 'peserta'

Notes
=====

- Response

200 Success
201 Created ( Create )
202 Created tapi bawa data
204 No Content ( Update,Delete )
400 Bad Request ( Error Validasi,Error yang disebabkan oleh user,Error Format tidak sesuai) | jangan digunakan dulu
401 Unauthorized
403 Access Denied
422 Error Validasi default laravel
404 Not Found
500 Server Error

- Notifikasi

    - INFO
    - ALERT

LOG
====


25/02
------
- Setting MVC

01/03
-----

- implementasi MVC ke prototype

