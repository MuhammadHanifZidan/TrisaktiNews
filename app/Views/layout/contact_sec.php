<section class="contact-us" id="contact">
  <div class="container">
    <div class="row">

      <div class="col-lg-9 align-self-center">
        <div class="row">
          <div class="col-lg-12">

            <form id="contact" action="<?= base_url('/contact/save') ?>" method="post">
              <div class="row">

                <div class="col-lg-12">
                  <h2>Hubungi Kampus Kami</h2>
                </div>

                <div class="col-lg-4">
                  <fieldset>
                    <input name="name" type="text" placeholder="Nama Anda..." required>
                  </fieldset>
                </div>

                <div class="col-lg-4">
                  <fieldset>
                    <input name="email" type="email" placeholder="Email Anda..." required>
                  </fieldset>
                </div>

                <div class="col-lg-4">
                  <fieldset>
                    <input name="subject" type="text" placeholder="Subjek..." required>
                  </fieldset>
                </div>

                <div class="col-lg-12">
                  <fieldset>
                    <textarea name="message" class="form-control" placeholder="Tulis pesan Anda..." required></textarea>
                  </fieldset>
                </div>

                <div class="col-lg-12">
                  <fieldset>
                    <button type="submit" id="form-submit" class="button">
                      Kirim Pesan
                    </button>
                  </fieldset>
                </div>

              </div>
            </form>

          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="right-info">
          <ul>

            <li>
              <h6>Phone Number</h6>
              <span>+62 812-3456-7890</span>
            </li>

            <li>
              <h6>Email Address</h6>
              <span>info@trisakti.ac.id</span>
            </li>

            <li>
              <h6>Street Address</h6>
              <span>Universitas Trisakti, Jakarta Barat, Indonesia</span>
            </li>

            <li>
              <h6>Website URL</h6>
              <span>www.trisakti.ac.id</span>
            </li>

          </ul>
        </div>
      </div>

    </div>
  </div>
</section>