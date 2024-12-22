<!-- ABOUT THE PROJECT -->
## About The Project

![Product Name Screen Shot][product-screenshot]

* Alexander Joshua Jason Komari - 2602103034 - Fitur Donation dan Documentation
* Jason Daxilia - 2602102012 - Fitur Artikel, Fitur Home Page, Header, Footer
* Jourdy Limdrian - 202104882 - UI/UX, Navbar dan Documentation
* Muhammad Nabil Mufid Thorif - 2602101520 - UI/UX dan Fitur About Us

SDG 2 = Zero Hunger

Zero Hunger adalah salah satu SDG yang diterapkan oleh PBB dimana bertujuan untuk memastikan setiap orang memiliki akses terhadap makanan yang cukup dan bergizi. Melalui Website ini, kami berharap dapat menjadi salah satu pendukung hal tersebut terealisasikan. Website ini memiliki 2 fitur utama yaitu :
* Fitur Donasi > User dapat memberikan donasi berupa dana yang dimana dapat membantu bagi mereka yang membutuhkan.
* Artikel > User dapat membaca artikel yang berhubungan dengan masalah kelaparan, dan juga artikel terkini terkait ketahanan pangan.
  
## Link Hosting
http://zerohungerwebprog.infinityfreeapp.com/
## Built With

* [![Laravel][Laravel.com]][Laravel-url]
* [![Bootstrap][Bootstrap.com]][Bootstrap-url]

## Struktur ERD
![gambar](https://github.com/user-attachments/assets/1cb279e5-1d5e-40d7-b55b-4f5978174608)

## Tampilan, Struktur, Model, Routes, Database, Controller
* **Model** > Terdapat 2 model yang digunakan yaitu **Donasi.php** dan **Artikel.php**
  ![gambar](https://github.com/user-attachments/assets/627da9ac-3191-496f-9b4a-2dce845814a2)
  ![gambar](https://github.com/user-attachments/assets/df9b2896-1c11-4bde-be6d-3bdfa6af3acd)

* **Routes** > Terdapat 3 route yang digunakan yaitu **Route Index** yang menampilkan halaman utama, **Route Donasi** yang memproses serta menyimpan data donasi ke database dan **Route Artikel** memenampilkan detail artikel berdasarkan ID yang diberikan.
  ![gambar](https://github.com/user-attachments/assets/a3cfd166-4c4a-46a4-aabf-3c923f6afe6a)

* **Controller** > Terdapat 3 fungsi pada HomeController yaitu **donationStore** untuk menyimpan juga memproses data donasi setelah melakukan validasi (tipe donasi Domestik/Internasional), **showArtikel** untuk menampilkan detail artikel berdasarkan ID , dan **index** untuk menampilkan halaman utama, total donasi dan daftar artikel dengan paginasi 3 artikel per halaman.
  ![gambar](https://github.com/user-attachments/assets/11333845-0e37-4550-a3a5-ae4e69fb1fd1)

* **Database** > Terdapat 2 migrations (donasis > pembuatan tabel donasi dan artikels > tabel artikel) dan 1 seeder yang digunakan (artikelSeeder > digunakan untuk mengisi tabel artikels)
  ![gambar](https://github.com/user-attachments/assets/fd3fabf9-bb8a-470e-b2a8-95fa68a47f41)
  ![gambar](https://github.com/user-attachments/assets/d319c3c3-fc9e-4f03-af1e-c8cb8485d7d6)
  ![gambar](https://github.com/user-attachments/assets/76cae88e-85e2-4c4f-8007-c002965eeac9)
  ![WhatsApp Image 2024-12-22 at 10 30 23_7a1f134f](https://github.com/user-attachments/assets/66ce1d0e-0be7-45ec-9f24-97528ec36143)
  ![WhatsApp Image 2024-12-22 at 10 31 04_d976f060](https://github.com/user-attachments/assets/4ee303a7-ee1d-4d19-807e-9385c64dc510)
  ![WhatsApp Image 2024-12-22 at 10 31 24_381376d2](https://github.com/user-attachments/assets/cbf27792-7c38-4e9c-bf70-0aedba94ef8b)

* **Tampilan**
  ![WhatsApp Image 2024-12-21 at 23 18 46_81393ea2](https://github.com/user-attachments/assets/44efcca1-95ad-4632-82e6-6658e573fbb8)
  ![WhatsApp Image 2024-12-21 at 23 19 17_39901c23](https://github.com/user-attachments/assets/1b3b9efc-a336-4e6c-9991-001c8cd9824f)
  ![WhatsApp Image 2024-12-21 at 23 19 53_58253a55](https://github.com/user-attachments/assets/127279b6-b3f1-4642-813f-29d23a58c0d2)
  ![WhatsApp Image 2024-12-21 at 23 20 24_3a3b5b36](https://github.com/user-attachments/assets/25f694ff-f9a0-44ec-b687-debb78a81a17)
  ![WhatsApp Image 2024-12-21 at 23 20 51_9ed9c648](https://github.com/user-attachments/assets/0485d9cd-e431-4642-ac4e-a70d8e77e8ed)
  ![WhatsApp Image 2024-12-21 at 23 21 06_3de8e3e6](https://github.com/user-attachments/assets/14cf9f56-7591-49c9-9cf5-75a5681d5372)
  ![WhatsApp Image 2024-12-21 at 23 21 26_dfc1772d](https://github.com/user-attachments/assets/78e91a10-eff5-4420-adbe-7bf5566f3c1f)
  
## Fitur Utama
* **Donasi** > Fitur ini memungkinkan pengguna memilih untuk memberikan dukungan finansial untuk membantu mengatasi kelaparan dan meningkatkan ketahanan pangan di berbagai wilayah (lokal/domestik maupun internasional).
 ![WhatsApp Image 2024-12-21 at 23 19 53_58253a55](https://github.com/user-attachments/assets/127279b6-b3f1-4642-813f-29d23a58c0d2)

* **Artikel** > Fitur ini menyediakan akses berbagai artikel terkait dengan isu kelaparan dan ketahanan pangan. Artikel-artikel ini dapat mencakup informasi kebijakan pangan, pertanian dan kelaparan global. Artikel bertujuan untuk meningkatkan kesadaran masyarakat tentang masalah kelaparan dan memberikan edukasi sehingga dapat membantu mengatasi isu tersebut.
 ![WhatsApp Image 2024-12-21 at 23 20 24_3a3b5b36](https://github.com/user-attachments/assets/25f694ff-f9a0-44ec-b687-debb78a81a17)
 
## Contact
Project Link: [https://github.com/jasondaxilia/AOL-WebProgramming.git](https://github.com/jasondaxilia/AOL-WebProgramming.git)

[product-screenshot]: public/img/Logo.png
[Laravel.com]: https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white
[Laravel-url]: https://laravel.com
[Bootstrap.com]: https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white
[Bootstrap-url]: https://getbootstrap.com
