<!-- ABOUT THE PROJECT -->
## About The Project

![Product Name Screen Shot][product-screenshot]

* Alexander Joshua Jason Komari - 2602103034 - Fitur Donation dan Documentation
* Jason Daxilia - 2602102012 - Fitur Artikel, Fitur Home Page, Header, Footer
* Jourdy Limdrian - 202104882 - UI/UX, Navbar dan Documentation
* Muhammad Nabil Mufid Thorif - 2602101520 - UI/UX dan Fitur About Us

SDG 2 = Zero Hunger

Zero Hunger adalah salah satu SDG yang diterapkan oleh PBB dimana bertujuan untuk memastikan setiap orang memiliki akses terhadap makanan yang cukup dan bergizi. Melalui Website ini, kami berharap dapat menjadi salah satu pendukung hal tersebut terealisasikan. Website ini memiliki 2 fitur utama yaitu :
* Fitur Donasi > User dapat memberikan donasi berupa dana yang dimana dapat membantu untuk menyediakan makanan yang cukup dan bergizi bagi mereka yang membutuhkan.
* Artikel > User dapat membaca artikel yang berhubungan dengan masalah kelaparan, dan juga artikel terkini terkait ketahanan pangan.
  
## Link Hosting

## Built With

* [![Laravel][Laravel.com]][Laravel-url]
* [![Bootstrap][Bootstrap.com]][Bootstrap-url]

## Struktur ERD

This is an example of how you may give instructions on setting up your project locally.
To get a local copy up and running follow these simple example steps.

## Tampilan, Struktur, Model, Routes, Database, Controller
* Model > Terdapat 2 model yang digunakan yaitu **Donasi.php** dan **Artikle.php**
  ![gambar](https://github.com/user-attachments/assets/627da9ac-3191-496f-9b4a-2dce845814a2)
  ![gambar](https://github.com/user-attachments/assets/df9b2896-1c11-4bde-be6d-3bdfa6af3acd)

* Routes > Terdapat 3 route yang digunakan yaitu **Route Index** yang menampilkan halaman utama, **Route Donasi** yang memproses serta menyimpan data donasi ke database dan **Route Artikel** memenampilkan detail artikel berdasarkan ID yang diberikan.
  ![gambar](https://github.com/user-attachments/assets/a3cfd166-4c4a-46a4-aabf-3c923f6afe6a)

* Controller > Terdapat 3 fungsi pada HomeController yaitu **donationStore** untuk menyimpan juga memproses data donasi setelah melakukan validasi (tipe donasi Domestik/Internasional), **showArtikel** untuk menampilkan detail artikel berdasarkan ID , dan **index** untuk menampilkan halaman utama
  ![gambar](https://github.com/user-attachments/assets/11333845-0e37-4550-a3a5-ae4e69fb1fd1)

  
* Database > 
  ![gambar](https://github.com/user-attachments/assets/fd3fabf9-bb8a-470e-b2a8-95fa68a47f41)
  ![gambar](https://github.com/user-attachments/assets/d319c3c3-fc9e-4f03-af1e-c8cb8485d7d6)

* Tampilan
* Struktur
  
## Fitur Utama

## Contact


Project Link: [https://github.com/your_username/repo_name](https://github.com/your_username/repo_name)


[product-screenshot]: public/img/Logo.png
[Laravel.com]: https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white
[Laravel-url]: https://laravel.com
[Bootstrap.com]: https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white
[Bootstrap-url]: https://getbootstrap.com
