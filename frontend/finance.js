const FINANCE_API =
    'http://localhost:3000/api/finance/summary'

const carousel = document.getElementById('financeCarousel')
const title = document.getElementById('financeTitle')
const value = document.getElementById('financeValue')
const description = document.getElementById('financeDescription')
const content = document.getElementById('financeContent')

const dots = document.querySelectorAll('.finance-dot')

const slides = [
    {
        title: 'Economia diária',
        description: 'Economia estimada de hoje',
        key: 'daily'
    },
    {
        title: 'Economia mensal',
        description: 'Economia acumulada neste mês',
        key: 'monthly'
    },
    {
        title: 'Economia anual',
        description: 'Economia acumulada neste ano',
        key: 'yearly'
    }
]

let financial = null
let currentIndex = 0
let carouselInterval = null
let transitionTimeout = null

const reducedMotion = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
)

const formatter = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL'
})

// Atualiza o conteúdo do card

function renderSlide() {

    const slide = slides[currentIndex]

    title.textContent = slide.title

    const savings = financial?.savings?.[slide.key]

    value.textContent = Number.isFinite(savings)
        ? formatter.format(savings)
        : 'R$ —'

    description.textContent = slide.description

    dots.forEach((dot, index) => {
        dot.classList.toggle(
            'active',
            index === currentIndex
        )

        dot.setAttribute(
            'aria-pressed',
            String(index === currentIndex)
        )
    })
}

// Troca o indicador com animação

function changeSlide(index) {

    currentIndex = index

    clearTimeout(transitionTimeout)

    content.classList.add('is-changing')

    transitionTimeout = setTimeout(() => {

        renderSlide()

        content.classList.remove('is-changing')

    }, reducedMotion.matches ? 0 : 250)
}

// Pausa o carrossel

function stopCarousel() {

    clearInterval(carouselInterval)

    carouselInterval = null
}

// Inicia o carrossel automático

function startCarousel() {

    stopCarousel()

    if (!financial || reducedMotion.matches) return

    carouselInterval = setInterval(() => {

        const nextIndex =
            (currentIndex + 1) % slides.length

        changeSlide(nextIndex)

    }, 4000)
}

// Busca os dados financeiros da API

async function loadFinance() {

    try {

        const response = await fetch(FINANCE_API, {
            method: 'GET',
            credentials: 'include'
        })

        if (!response.ok) {
            throw new Error(
                `Erro HTTP: ${response.status}`
            )
        }

        financial = await response.json()

        renderSlide()

        if (
            !carouselInterval &&
            !carousel.matches(':hover, :focus-within')
        ) {
            startCarousel()
        }

    } catch (error) {

        console.error('Erro financeiro:', error)

        stopCarousel()
        clearTimeout(transitionTimeout)

        financial = null

        content.classList.remove('is-changing')

        value.textContent = 'R$ —'

        description.textContent =
            'Não foi possível carregar os dados financeiros.'

    }
}

// Pausa enquanto o mouse estiver sobre o card

carousel.addEventListener('mouseenter', stopCarousel)

carousel.addEventListener('mouseleave', () => {

    if (!carousel.matches(':focus-within')) {
        startCarousel()
    }

})

// Pausa também durante a navegação pelo teclado

carousel.addEventListener('focusin', stopCarousel)

carousel.addEventListener('focusout', event => {

    if (
        !carousel.contains(event.relatedTarget) &&
        !carousel.matches(':hover')
    ) {
        startCarousel()
    }

})

// Permite selecionar os indicadores manualmente

dots.forEach(dot => {

    dot.addEventListener('click', () => {

        if (!financial) return

        const index = Number(dot.dataset.index)

        changeSlide(index)

    })
})

// Carrega os dados ao abrir a página

// Carregamento inicial
loadFinance()

// Atualização automática dos dados
setInterval(loadFinance, 30000)

// Atualização manual
document.getElementById('btn-refresh')
    .addEventListener('click', loadFinance)