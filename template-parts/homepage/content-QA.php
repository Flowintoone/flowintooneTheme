<style>
    /* Container principale */
.qa-section {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  background-color: #f7f3ef;
  padding: 40px 16px;
}

/* Linea viola in alto */
.qa-section .top-line {
    position: absolute;
    top: 16px;
    left: 0px;
    width: 150px;
    height: 15px;
    background-color: var(--mid-1);
}

/* Card principale */
.qa-card {
  position: relative;
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  padding: 24px;
  max-width: 400px;
  text-align: center;
  margin-top: 32px;
}

/* Cerchio Q&A */
.qa-circle {
    position: absolute;
    top: -32px;
    left: 50%;
    height: 70px;
    width: 70px;
    align-content: center;
    transform: translateX(-50%);
    background: var(--mid-2);
    color: white;
    font-weight: 500;
    border-radius: 100%;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
    font-size: 18px;
}

/* Titoli */
.qa-card h3 {
  font-size: 18px;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 8px;
}

/* Testo paragrafo */
.qa-card p {
  font-size: small;
  color: #4b5563;
  line-height: 1.5;
}

/* Spaziatura tra sezioni */
.qa-card .qa-item , .qa-card .qa-item-b{
    margin-bottom: 24px;
    font-family: var(--font-Comfortaa);
}
.qa-card .qa-item {
    text-align: start;
}
.qa-card .qa-item-b {
    text-align:end;
}
.qa-item-text{
    font-family: var(--font-Nunito);
}
/* Bottone PDF */
.qa-card .download-btn {
  background-color: #f59e0b;
  color: white;
  font-weight: 600;
  padding: 5px 24px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: background-color 0.3s ease;
}

.qa-card .download-btn:hover {
  background-color: #d97706;
}

</style>
<div class="qa-section">
  <div class="top-line"></div>
  <div class="qa-card">
    <div class="qa-circle">Q&A</div>

    <div class="mt-6">
      <div class="qa-item">
        <h3>Cos’è FlowIntoOne?</h3>
        <p class="qa-item-text">
          FlowIntoOne è una piattaforma digitale che riunisce artigiani, piccoli negozi,
          fornitori e freelance in un unico spazio online, offrendo loro maggiore visibilità
          e nuove opportunità di crescita.
        </p>
      </div>

      <div class="qa-item-b">
        <h3>Qual è il nostro obiettivo?</h3>
        <p class="qa-item-text">
          Rendere facile per le persone scoprire realtà autentiche e di qualità, evitando la
          fatica di cercarle tra social e piattaforme dispersive.
        </p>
      </div>

      <!-- Download Button -->
      <a href="https://www.flowintoone.it/wp-content/uploads/2025/09/Analisi-di-Flow.pdf" 
        target="_blank" 
        class="download-btn">
        Scarica PDF
      </a>
    </div>
  </div>
</div>
