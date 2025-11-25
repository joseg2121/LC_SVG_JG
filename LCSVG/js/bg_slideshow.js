// bg_slideshow.js
// Insira suas imagens na pasta /LCSVG/images/ e ajuste os nomes abaixo.
// Exemplo: /LCSVG/images/bg1.jpg, /LCSVG/images/bg2.jpg, ...

(function(){
    // Lista de imagens (ajuste os nomes e quantidade conforme tiver).
    // Por padrão aqui usamos paisagens de destinos famosos — placeholder SVGs
    // foram criados automaticamente em images/ com estes nomes. Você pode
    // substituir por fotos JPG/WEBP mantendo o mesmo nome (sistema aceita
    // também .jpg/.webp se preferir).
    const images = [
       
    ];

    // Tempo de exibição de cada slide (segundos)
    // Padrão: 5s. Pode ser sobrescrito por página usando <body data-slide-duration="4"> (em segundos).
    const defaultSlideDuration = 5;
    const body = document.getElementsByTagName('body')[0];
    const slideDuration = (body && body.dataset && body.dataset.slideDuration)
        ? parseFloat(body.dataset.slideDuration) || defaultSlideDuration
        : defaultSlideDuration;

    // Cria container apenas se houver imagens configuradas
    if(!images || images.length === 0) return;

    // Criar container principal
    const container = document.createElement('div');
    container.id = 'bgSlideshow';

    // Criar overlay para contraste
    const overlay = document.createElement('div');
    overlay.id = 'bgOverlay';

    // Total duration
    const totalDuration = images.length * slideDuration;

    images.forEach((src, idx) => {
        const slide = document.createElement('div');
        slide.className = 'bg-slide';
        slide.style.backgroundImage = `url('${src}')`;
        // Animação com delay crescente
        slide.style.animation = `bgFade ${totalDuration}s linear ${idx * slideDuration}s infinite`;
        container.appendChild(slide);
    });

    // Inserir no body (como primeiro filho) para ficar atrás do conteúdo
    if(body.firstChild) {
        body.insertBefore(container, body.firstChild);
        body.insertBefore(overlay, body.firstChild);
    } else {
        body.appendChild(container);
        body.appendChild(overlay);
    }

    // Carregamento das imagens: tenta pré-carregar e remove slide caso falhe
    const slides = container.querySelectorAll('.bg-slide');
    slides.forEach((slide, i) => {
        const url = images[i];
        const img = new Image();
        img.onload = function(){
            // ok
        };
        img.onerror = function(){
            // se não carregar, remove o slide
            slide.parentNode && slide.parentNode.removeChild(slide);
        };
        img.src = url;
    });

})();
