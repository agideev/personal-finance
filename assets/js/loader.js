document.addEventListener("DOMContentLoaded", () => {
  const loader = document.getElementById("top-loader");

  document.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", function (e) {
      const href = this.getAttribute("href");
      const target = this.getAttribute("target");

      if (
        !href ||
        href.startsWith("#") ||
        href.startsWith("javascript:") ||
        target === "_blank" ||
        e.ctrlKey || e.metaKey || e.shiftKey
      ) {
        return;
      }

      // Reinicia a animação CSS removendo as classes
      loader.classList.remove("done", "loading");
      loader.style.width = "0%";

      // Força a reinicialização no DOM
      void loader.offsetWidth;

      // Inicia o preenchimento suave
      loader.classList.add("loading");
    });
  });
});

// Ao carregar a nova página (ou voltar pelo histórico), encerra suavemente a barra
window.addEventListener("pageshow", () => {
  const loader = document.getElementById("top-loader");
  if (loader) {
    loader.classList.remove("loading");
    loader.classList.add("done");
  }
});
