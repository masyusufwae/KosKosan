
@extends('layouts.main')
  <!-- nav bar start  -->
 

  <!-- billboard start  -->
  <section id="home">
    <div class="container ">
      <div class="row flex-lg-row-reverse align-items-center ">

        <div class="col-lg-6">
          <img src="{{ asset('kosteme/images/billboard.png') }}" class="d-block mx-lg-auto img-fluid" alt="Bootstrap Themes" width="700"
            height="500" loading="lazy">
        </div>

        <div class="col-lg-6">
          <h1 class=" text-capitalize  lh-1 my-3">Mau cari kost murah? Di sini aja</h1>
          <p class="lead">Temukan kost impianmu dengan harga terjangkau dan fasilitas lengkap.</p>
          <nav class="navbar navbar-expand-lg billboard-nav">
            <div class="container billboard-search p-0">

              <div class="row billboard-row">
                <div class="col-lg-3 billboard-select">
                  <select class="form-select mb-2 mb-lg-0" aria-label="Purpose">
                    <option selected>Purpose</option>
                    <option value="1">Per Bulan</option>
                    <option value="2">Per 4 Bulan</option>
                    <option value="3">Per Tahun</option>

                  </select>
                </div>
                <div class="col-lg-3 billboard-select">
                  <select class="form-select mb-2 mb-lg-0" aria-label="Location">
                    <option selected>Location</option>
                    <option value="1">Bantul</option>
                    <option value="2">Sleman</option>
                    <option value="3">Kota Yogyakarta</option>
                  </select>
                </div>
                <div class="col-lg-3 billboard-select">
                  <select class="form-select mb-2 mb-lg-0" aria-label="Type">
                    <option selected>Type</option>
                    <option value="1">1 Rumah</option>
                    <option value="2">Lantai 2</option>
                    <option value="3">Lorong</option>

                  </select>
                </div>

                <div class="col-lg-3 billboard-btn">
                  <button type="submit" class="btn btn-primary btn-lg billboard-search">Cari</button>
                </div>
              </div>


            </div>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Feature start  -->


  <!-- Residence start  -->
  <section id="Kost-favorit">
    <div class="container  my-5 py-5">
      <h2 class="text-capitalize m-0 py-lg-5">Kost Favorit</h2>

      <div class="swiper residence-swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item15.png') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Melati Putri</h5>
                </a>
                <p class="card-text text-muted mb-1">Condongcatur, Sleman</p>
                <p class="kost-price mb-3">Rp 1.500.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Kamar mandi dalam</li>
                    <li>Dua lantai</li>
                    <li>Wifi tanpa bayar</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item16.png') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Griya Pagi</h5>
                </a>
                <p class="card-text text-muted mb-1">Pogung, Sleman</p>
                <p class="kost-price mb-3">Rp 1.250.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>AC setiap kamar</li>
                    <li>Wifi tanpa bayar</li>
                    <li>Parkir motor luas</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item17.png') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Arjuna</h5>
                </a>
                <p class="card-text text-muted mb-1">Gejayan, Yogyakarta</p>
                <p class="kost-price mb-3">Rp 950.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Dapur bersama</li>
                    <li>Wifi tanpa bayar</li>
                    <li>Dekat kampus</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item1.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Kenanga</h5>
                </a>
                <p class="card-text text-muted mb-1">Babarsari, Sleman</p>
                <p class="kost-price mb-3">Rp 1.800.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>AC & kamar mandi dalam</li>
                    <li>Parkir mobil & motor</li>
                    <li>Wifi tanpa bayar</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item2.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Cempaka</h5>
                </a>
                <p class="card-text text-muted mb-1">Jakal km 7, Sleman</p>
                <p class="kost-price mb-3">Rp 1.100.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Laundry sudah include</li>
                    <li>Wifi tanpa bayar</li>
                    <li>Area jemur tertutup</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item3.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Dahlia</h5>
                </a>
                <p class="card-text text-muted mb-1">Seturan, Sleman</p>
                <p class="kost-price mb-3">Rp 1.400.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Kamar mandi dalam</li>
                    <li>Dua lantai</li>
                    <li>Dapur bersama</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item4.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Flamboyan</h5>
                </a>
                <p class="card-text text-muted mb-1">Kaliurang, Sleman</p>
                <p class="kost-price mb-3">Rp 1.000.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Wifi tanpa bayar</li>
                    <li>Air panas</li>
                    <li>Balkon bersama</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>

        </div>




      </div>

      <div class="residence-btn">
        <a href="index.html" class="btn btn-primary btn-lg my-5">View All Properties</a>
      </div>

    </div>
  </section>

  <!-- Rekomendasi kost -->
  <section id="Rekomendasi-kost">
    <div class="container  my-5 py-5">
      <h2 class="text-capitalize m-0 py-lg-5">Rekomendasi Kost</h2>

      <div class="swiper residence-swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item15.png') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Melati Putri</h5>
                </a>
                <p class="card-text text-muted mb-1">Condongcatur, Sleman</p>
                <p class="kost-price mb-3">Rp 1.500.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Kamar mandi dalam</li>
                    <li>Dua lantai</li>
                    <li>Wifi tanpa bayar</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item16.png') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Griya Pagi</h5>
                </a>
                <p class="card-text text-muted mb-1">Pogung, Sleman</p>
                <p class="kost-price mb-3">Rp 1.250.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>AC setiap kamar</li>
                    <li>Wifi tanpa bayar</li>
                    <li>Parkir motor luas</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item17.png') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Arjuna</h5>
                </a>
                <p class="card-text text-muted mb-1">Gejayan, Yogyakarta</p>
                <p class="kost-price mb-3">Rp 950.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Dapur bersama</li>
                    <li>Wifi tanpa bayar</li>
                    <li>Dekat kampus</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item1.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Kenanga</h5>
                </a>
                <p class="card-text text-muted mb-1">Babarsari, Sleman</p>
                <p class="kost-price mb-3">Rp 1.800.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>AC & kamar mandi dalam</li>
                    <li>Parkir mobil & motor</li>
                    <li>Wifi tanpa bayar</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item2.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Cempaka</h5>
                </a>
                <p class="card-text text-muted mb-1">Jakal km 7, Sleman</p>
                <p class="kost-price mb-3">Rp 1.100.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Laundry sudah include</li>
                    <li>Wifi tanpa bayar</li>
                    <li>Area jemur tertutup</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item3.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Dahlia</h5>
                </a>
                <p class="card-text text-muted mb-1">Seturan, Sleman</p>
                <p class="kost-price mb-3">Rp 1.400.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Kamar mandi dalam</li>
                    <li>Dua lantai</li>
                    <li>Dapur bersama</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card">
              <a href="#"><img src="{{ asset('kosteme/images/item4.jpg') }}" class="card-img-top" alt="image"></a>
              <div class="card-body p-0 kost-card">
                <a href="#">
                  <h5 class="card-title pt-4">Kost Flamboyan</h5>
                </a>
                <p class="card-text text-muted mb-1">Kaliurang, Sleman</p>
                <p class="kost-price mb-3">Rp 1.000.000 / bulan</p>

                <div class="card-text">
                  <ul class="facility-list">
                    <li>Wifi tanpa bayar</li>
                    <li>Air panas</li>
                    <li>Balkon bersama</li>
                  </ul>
                </div>

              </div>
            </div>
          </div>

        </div>




      </div>

      <div class="residence-btn">
        <a href="index.html" class="btn btn-primary btn-lg my-5">View All Properties</a>
      </div>

    </div>
  </section>



  <!--About us start  -->
  <section id="about-us">
  <div class="container">
    <div class="row py-lg-5">

      <h2 class="text-capitalize text-center m-0 py-lg-5">Tentang KostGweh</h2>

      <div class="col-lg-12">
        <p class="text-center">
          <strong>KostGweh</strong> hadir sebagai platform teknologi yang menghubungkan pemilik dan pencari kost di Indonesia secara mudah dan praktis. 
          Sejak hadir, KostGweh berkomitmen membantu banyak orang menemukan hunian yang nyaman dengan tagline 
          <em>“Cari Kost Lebih Mudah”</em>.
        </p>

        <h4 class="mt-5">Menghubungkan Pemilik dan Pencari Kost</h4>
        <p>
          Dengan ribuan iklan kost yang telah terverifikasi, KostGweh membantu pencari kost menemukan tempat tinggal impian 
          melalui fitur pencarian yang mudah digunakan. Selain itu, tersedia juga informasi dan konten seputar dunia kost 
          yang dapat menjadi referensi terpercaya bagi pengguna.
        </p>

        <p>
          Bagi pemilik kost, KostGweh memberikan kemudahan dalam memasarkan properti tanpa harus keluar rumah. 
          Setiap harinya, banyak pengunjung yang siap menemukan dan menyewa kost Anda. 
          Kami terus berinovasi untuk memberikan kenyamanan dan kemudahan bagi penyewa maupun pemilik kost.
        </p>

        <h4 class="mt-5">Data Kost Seluruh Indonesia</h4>
        <p>
          Semua data kost yang ditampilkan di KostGweh dijaga agar tetap akurat dan terbaru. 
          Setiap listing melalui proses verifikasi sehingga sesuai dengan deskripsi dan foto yang ditampilkan, 
          memberikan rasa aman bagi calon penghuni.
        </p>

        <p>
          Saat ini, KostGweh telah memiliki banyak pilihan kamar kost yang tersebar di berbagai kota dan kabupaten di Indonesia. 
          Kami juga terus memperbarui data secara berkala demi menjaga kepercayaan dan kepuasan pengguna.
        </p>

        <p class="mt-4">
          Harapan kami, KostGweh dapat terus memberikan informasi dan pelayanan terbaik sebagai solusi bagi pemilik 
          dan pencari kost. Jika Anda memiliki saran atau masukan, silakan hubungi kami melalui halaman pusat bantuan.
        </p>
      </div>

    </div>
  </div>
</section>

<script>
  // Keep navbar underline in sync with the section currently in view
  document.addEventListener('DOMContentLoaded', () => {
    const sections = Array.from(document.querySelectorAll('section[id]'));
    const navLinks = Array.from(document.querySelectorAll('#navbar-example2 .nav-link[href^="#"]'))
      .filter(link => sections.some(sec => `#${sec.id}` === link.getAttribute('href')));
    const header = document.getElementById('nav');
    const navHeight = header ? header.offsetHeight : 90;

    // add runtime scroll margin so anchors land below the fixed header
    sections.forEach(sec => {
      sec.style.scrollMarginTop = `${navHeight + 12}px`;
    });

    const setActive = (id) => {
      navLinks.forEach(link => {
        const match = link.getAttribute('href') === `#${id}`;
        link.classList.toggle('active', match);
        if (match) {
          link.setAttribute('aria-current', 'true');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          setActive(entry.target.id);
        }
      });
    }, {
      rootMargin: `-${navHeight + 10}px 0px -60% 0px`,
      threshold: [0.3, 0.6]
    });

    sections.forEach(section => observer.observe(section));
  });
</script>
