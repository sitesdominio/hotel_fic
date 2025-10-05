// Variáveis para controlar os carrosséis
const currentSlide = {
  1: 0, // Carrossel 1
  2: 0, // Carrossel 2
}

const totalSlides = 3 // Total de imagens por carrossel

// Função para ir para a próxima imagem
function nextImage(carouselId) {
  currentSlide[carouselId] = (currentSlide[carouselId] + 1) % totalSlides
  updateCarousel(carouselId)
  updateIndicators(carouselId)
}

// Função para ir para a imagem anterior
function prevImage(carouselId) {
  currentSlide[carouselId] = (currentSlide[carouselId] - 1 + totalSlides) % totalSlides
  updateCarousel(carouselId)
  updateIndicators(carouselId)
}

// Função para ir para uma imagem específica
function currentImage(carouselId, slideIndex) {
  currentSlide[carouselId] = slideIndex - 1
  updateCarousel(carouselId)
  updateIndicators(carouselId)
}

// Função para atualizar a posição do carrossel
function updateCarousel(carouselId) {
  const carouselImages = document.getElementById(`carousel-images-${carouselId}`)
  const translateX = -currentSlide[carouselId] * (100 / totalSlides)
  carouselImages.style.transform = `translateX(${translateX}%)`
}

// Função para atualizar os indicadores
function updateIndicators(carouselId) {
  const carousel = document.querySelector(`[data-carousel="${carouselId}"]`)
  const indicators = carousel.querySelectorAll(".indicator")

  indicators.forEach((indicator, index) => {
    indicator.classList.toggle("active", index === currentSlide[carouselId])
  })
}

// Auto-play opcional (descomente se quiser que as imagens mudem automaticamente)
/*
function autoPlay() {
    setInterval(() => {
        nextImage(1);
        nextImage(2);
    }, 5000); // Muda a cada 5 segundos
}

// Iniciar auto-play quando a página carregar
document.addEventListener('DOMContentLoaded', autoPlay);
*/

// Adicionar suporte para navegação por teclado
document.addEventListener("keydown", (e) => {
  if (e.key === "ArrowLeft") {
    prevImage(1)
    prevImage(2)
  } else if (e.key === "ArrowRight") {
    nextImage(1)
    nextImage(2)
  }
})

// Adicionar suporte para touch/swipe em dispositivos móveis
let startX = 0
let endX = 0

document.addEventListener("touchstart", (e) => {
  startX = e.touches[0].clientX
})

document.addEventListener("touchend", (e) => {
  endX = e.changedTouches[0].clientX
  handleSwipe(e.target)
})

function handleSwipe(target) {
  const carousel = target.closest(".carousel")
  if (!carousel) return

  const carouselId = Number.parseInt(carousel.getAttribute("data-carousel"))
  const swipeThreshold = 50

  if (startX - endX > swipeThreshold) {
    // Swipe left - próxima imagem
    nextImage(carouselId)
  } else if (endX - startX > swipeThreshold) {
    // Swipe right - imagem anterior
    prevImage(carouselId)
  }
}

// Pausar auto-play quando o mouse estiver sobre o carrossel
document.querySelectorAll(".carousel").forEach((carousel) => {
  carousel.addEventListener("mouseenter", () => {
    carousel.style.animationPlayState = "paused"
  })

  carousel.addEventListener("mouseleave", () => {
    carousel.style.animationPlayState = "running"
  })
})
