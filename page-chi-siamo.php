<?php
    get_header();

    $chi_siamo_hero_img  = get_field('chi_siamo_hero_img');   
    $second_chi_siamo_image   = get_field('second_chi_siamo_image');    

?>
<style>
:root{
  --bg:#f3f2f8; --ink:#1d1c22; --muted:#6b6b76;
  --card:#ffffff; --ph:#e6e6ee; --radius:18px;
}
/* scope */
.aboutus-page *{box-sizing:border-box}

/* wrapper */
.aboutus-wrap{
    margin: 0 auto;
    padding: 18% 6%;
    color: var(--cream)
    line-height: 1.55;
    font-family: var(--font-Comfortaa);
    background: linear-gradient(180deg, #8E44AD 29%, #F8F4EC 80%);
}

/* headings & text */
.aboutus-page h2{
  font-size: 20px;
  margin: 0px;
  text-align: end;
  color: var(--cream);
  font-weight: 600;
}
.aboutus-row h2{ 
  font-size: 16px;
  text-align: start;
}
.aboutus-page h3{font-size:15px;margin:16px 0 8px}
.aboutus-page p{margin:0 0 10px;font-size:14px}
.aboutus-intro{
    color: var(--cream);
    text-align: end;
}
.aboutus-muted{color:var(--muted)}
.aboutus-center{text-align:center}
.aboutus-mt-10{margin-top:10px}
.aboutus-mt-12{margin-top:12px}

/* abstract header */
.aboutus-hero{
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.aboutus-blob {
   position: relative;
    width: 55%;
    max-width: 420px;
    height: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    border-radius: 100px 100px 2px;
    box-shadow: 2px 2px 4px var(--cream);
}

.aboutus-blob img {
    position: relative;
    max-width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
}
img.aboutus-hero-dot{
  width: 36%;
}

.aboutus-dot{position:absolute;right:70px;top:12px;width:18px;height:18px;background:var(--ph);border-radius:50%}
.aboutus-dot-sm{right:62px;top:50px;width:12px;height:12px}
.aboutus-dot-lg{right:22px;top:22px;width:36px;height:36px}

/* cards (kept for future use) */
.aboutus-card{
  background:var(--card); border-radius:var(--radius); padding:14px;
  box-shadow:0 1px 0 rgba(248, 175, 175, 0.04),0 6px 18px rgba(22,27,29,.06)
}
.aboutus-card-tight{padding:10px}
.aboutus-card-hero{padding:16px;border-radius:14px}

/* placeholder boxes */
.aboutus-ph-img{
    display: flex;
    width: 55%;
    height: 100%;
    align-items: center;
    justify-content: center;
    min-height: 80px;
    background: var(--ph);
    border-radius: 85px 85px 10px 85px;
    border: 2px dashed #cfd1de;
    color: #9aa0b5;
    font-size: 12px;
}
.aboutus-ph-img.founder{
    width: 150px;
    border-radius: 85px 85px 85px 10px;
    height: 80%;
    min-height: 200px;
}
.aboutus-ph-img-large{min-height:260px}

/* grid row */
.aboutus-row {
   display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 14px;
    align-items: end;
    margin:15% 0px 5%;
    justify-items: start;
}
.aboutus-row h2{
  color:var(--color-base-creame)
}
.aboutus-row img{
    background: var(--color-base-creame);
    padding: 2%;
    border-radius: 100%;
}
/* avatars */

.aboutus-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

ul.aboutus-avatars{
  display:flex;gap:18px;justify-content:space-between;list-style:none;padding:0;margin:12px 0 2px
}
.aboutus-avatars li{display:flex;flex-direction:column;align-items:center;gap:6px;min-width:0;flex:1}
.aboutus-avatar{
  width:85px;height:85px;border-radius:50%;background:var(--ph);
  display:flex;align-items:center;justify-content:center;border:2px dashed #cfd1de
}
.aboutus-avatars small{font-size:12px;color:var(--muted)}

.aboutus-story-text{
  color:var(--color-base-creame)
}
.avatar-section{
    margin-top: 30px;
    text-align: center;
}

@media (min-width: 680px){
  .aboutus-wrap{max-width:760px;padding:24px}
  .aboutus-page h2{font-size:26px}
  .aboutus-page p{font-size:14px}
  .aboutus-row{grid-template-columns:1.2fr .8fr}
  .aboutus-ph-img-large{min-height:360px}
  .aboutus-avatar{width:72px;height:72px}
}
</style>

<section class="aboutus-page aboutus-wrap" aria-label="About Flow Into One">
  <!-- abstract header -->
  <div class="aboutus-abstract">
    <div class="aboutus-hero">
        <div class="aboutus-blob" data-aos="zoom-in" data-aos-duration="2500">
          <img src="<?php echo esc_url( $chi_siamo_hero_img )?>" alt="Flow Into One Logo">
      </div>
      <img  data-aos="zoom-out-down" data-aos-duration="2000"  class="aboutus-hero-dot" aria-hidden="true" src="<?php echo esc_url('https://www.flowintoone.it/wp-content/uploads/2025/09/Group-43.png'); ?>" alt="">
    </div>
    <div class="aboutus-text" data-aos="zoom-in" data-aos-duration="2500" ></div>
        <h2 >Chi sono </h2>
        <p class="aboutus-intro"  >
            Ciao, sono Lin una sognatrice di 24 anni con una grande passione per la creatività, le persone e la costruzione di connessioni significative.
            Sono sempre stata affascinata dalla bellezza della diversità. Avendo vissuto in tre paesi diversi e parlando cinque lingue,
            ho imparato che ogni persona, ogni cultura e ogni storia ha qualcosa di unico da offrire.
        </p>
       
    </div>
    <div class="aboutus-row">
    <h2 data-aos="fade-down" data-aos-duration="2000"  >Come è nato il progetto</h2>
          <img data-aos="zoom-in" data-aos-duration="2000" src="<?php echo esc_url( $second_chi_siamo_image )?>" alt="Flow Into One Logo">
        </div>
      <div class="aboutus-story-text">
        <p data-aos="zoom-in" data-aos-duration="2500" >
          Il mio percorso non è stato lineare. Dal crochet al sport , dalla musica  alla sviluppo software , ho esplorato molte passioni.
          Ma c’è sempre stato un filo conduttore: il desiderio di creare qualcosa di mio, qualcosa che porti valore e libertà non solo per me, ma anche per gli altri.
        </p>
      <p data-aos="zoom-in" data-aos-duration="3000" >
        Così è nato Flow Into One: uno spazio dove piccoli negozi, artigiani e freelance possono essere visti, apprezzati e supportati, senza essere soffocati dai grandi marchi.
        Attraverso questo progetto, spero di lasciare un segno positivo e di aiutare gli altri a crescere, mentre continuo a crescere anch’io.
      </p>
    </div>
  </div>
  <div class=" flex flex-col ">
      <div class=" flex flex-col  ">   
        <img data-aos="zoom-in" data-aos-duration="2000"  class=" w-26" src="https://www.flowintoone.it/wp-content/uploads/2025/09/Group-45-1.png"/>
        <h3 data-aos="zoom-in" data-aos-duration="2500">Misione</h3>
        <p data-aos="zoom-in" data-aos-duration="2500" >
          Offrire agli artigiani, ai piccoli negozi e ai freelance uno spazio digitale chiaro, ordinato e credibile dove presentarsi al meglio, senza costi iniziali elevati e senza competenze tecniche.
          Allo stesso tempo, aiutare le persone a trovare professionisti affidabili, prodotti fatti a mano e attività di qualità senza perdersi tra social, fake, troppa scelta o poca fiducia.
        </p>
      </div>
      <div class=" flex flex-col ">       
        <img class=" w-24 self-end" data-aos="zoom-in" data-aos-duration="2000"  src="https://www.flowintoone.it/wp-content/uploads/2025/08/Group-40.png"/>   
        <h3 data-aos="zoom-in" data-aos-duration="2500">Vissione</h3>
        <p data-aos="zoom-in" data-aos-duration="2500">
          Creare un posto unico dove persone e artigiani si incontrano facilmente, senza confusione, senza ricerche infinite e senza bisogno di conoscere il digitale.
          Vogliamo rendere semplice scoprire realtà autentiche, locali e affidabili, offrendo allo stesso tempo agli artigiani più visibilità, più opportunità e un modo sostenibile per crescere online.
        </p>
    </div>

  </div>

</section>

<?php
    get_footer()
?>
