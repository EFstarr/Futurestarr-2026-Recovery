/* Thank You page (app-v2) */
.navbar { background: #151829 !important; }

.fs-thankyou { margin-top: 115px; margin-bottom: 35px; }
.fs-thankyou__card {
  background: #fff;
  padding-top: 40px;
  padding-bottom: 0;
  width: 50%;
  box-shadow: -1px 3px 24px -9px #333;
}

.fs-thankyou__banner { width: 95%; }

.fs-thankyou__panel {
  padding: 0;
  background: linear-gradient(0deg, #d84435, #ffffff);
  margin-top: -29px;
  z-index: 0;
}

.fs-thankyou__content { padding: 24px 12px 30px; }

.fs-thankyou__title {
  text-align: center;
  margin-top: 50px;
  font-family: 'Overpass', sans-serif;
  font-weight: 700;
}

.fs-thankyou__body {
  text-align: center;
  font-size: 18.5px;
  font-family: 'Overpass', sans-serif;
}

.fs-thankyou__logo { margin-top: 50px; }

/* Modal cleanup */
.fs-authmodal__body { position: relative; padding: 0 15px; }
.fs-authmodal__left { background: #fff; }
.fs-authmodal__headline { color: #ff503f; font-weight: 600; margin: 54px 0 0; }
.fs-authmodal__copy { margin: 0; text-align: center; }
.fs-authmodal__right {
  min-height: 340px;
  background-image: url("/assets/images/new_pop_up.jpg");
  background-size: cover;
  background-position: left;
}
.fs-authmodal__spacer { height: 340px; }

/* Responsive */
@media (max-width: 567px) {
  .fs-thankyou__card { width: 80%; }
  .fs-thankyou__banner { width: 100%; }
}
