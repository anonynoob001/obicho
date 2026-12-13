<?php $this->extends('dashboard', ['title' => $title]); ?>



<div class="flex flex-col space-y-6 ml-1 md:px-10 md:mt-10 mt-5 items-center select-none">
    <div class="relative mb-5 md:max-w-screen-xl lg:max-w-screen-xl h-[15vh] w-[100%] md:h-[40vh] lg:h-[40vh] rounded-md overflow-hidden">
        <a class=" open-modal-premium" data-target="deposito">
            <img 
            alt="Indique e ganhe no Jogo do Bicho"
            loading="eager" decoding="async" data-nimg="fill" id="banner"
            class="hover:opacity-90 transition-opacity duration-200 cursor-pointer rounded-xl" 
            sizes="100vw" 
            srcset="https://i.imgur.com/gQ9S5Os.png" 
            src="https://i.imgur.com/gQ9S5Os.png" 
            style="position: absolute; height: 100%; width: 100%; inset: 0px; object-fit: cover; color: transparent;"></a>
        </div>
    <div class="w-full max-w-screen-xl flex flex-col select-none">
        <h2 class="text-clip font-bold text-white self-start px-1"> Jogo do Bicho online</h2>
        <div class="flex flex-wrap space-y mt-1">
            <a class="w-1/2 md:w-1/4 p-1 rounded-xl" href="/jogar">
                <img alt="Receba seu prêmio na hora via pix. Pule da Sorte" 
                loading="eager" 
                width="1080" height="1080" 
                decoding="async" data-nimg="1" class="rounded-xl" 
                srcset="banners/bannerzinho1.gif" 
                src="banners/bannerzinho1.gif" style="color: transparent;"></a>
                <a href="https://wa.me/5585999338873" class="w-1/2 md:w-1/4 p-1 rounded-xl">
                <img alt="Entre para nosso grupo exclusivo" 
                loading="eager" width="1080" height="1080" decoding="async" data-nimg="1" 
                class="rounded-xl" 
                srcset="banners/bannerzinho2.gif" 
                src="banners/bannerzinho2.gif" style="color: transparent;"></a>
                <a class="w-1/2 md:w-1/4 p-1 rounded-xl" href="jogar">
                <img alt="Bonus de indicação - Ganhe R$ 15,00 por amigo indicado! - Jogo do Bicho online" loading="eager" width="1080" height="1080" decoding="async" data-nimg="1" class="rounded-xl" 
                srcset="banners/bannerzinho3.gif" 
                src="banners/bannerzinho3.gif" style="color: transparent;"></a><a class="w-1/2 md:w-1/4 p-1 rounded-xl" href="/jogar">
                <img alt="Quarta e Sábado é dia da FEDERAL! Jogo do Bicho" loading="eager" width="1080" height="1080" decoding="async" data-nimg="1" class="rounded-xl" 
                srcset="banners/bannerzinho4.gif" 
                src="banners/bannerzinho4.gif" style="color: transparent;"></a></div>
        <div class="flex flex-wrap space-y mt-5">
            <div class="w-full md:w-1/2 p-4">
                <h2 class="text-clip font-bold text-white self-start"> Sobre o Jogo do Bicho Online</h2>
                <p class="text-sm font-regular text-white">O Jogo do Bicho é uma das formas de jogo mais populares no Brasil, onde os jogadores escolhem números associados a animais. Aqui na Pule da Sorte, oferecemos resultados online, cotações atualizadas, palpites e muito mais. Confira os últimos resultados e dicas exclusivas! <a href="/jogar"><span class="text-green-500 underline cursor-pointer">Jogue agora!</span></a></p>
            </div>
            <div class="w-full md:w-1/2 p-4">
                <h2 class="text-clip font-bold text-white self-start"> Observamentos</h2>
                <p class="text-sm font-regular text-white">Existem muitos jogos diferentes disponíveis na internet, incluindo o Jogo do Bicho, mas é importante escolher o tipo certo de jogo e compreender as regras antes de começar a jogar. Além disso, é importante verificar os resultados dos jogos regularmente para saber se você ganhou ou não. Em geral, o Jogo do Bicho é uma forma popular de entretenimento no Brasil e, se jogado com cautela, pode ser divertido e emocionante. No entanto, é importante lembrar sempre que jogar com moderação e fazer suas apostas com responsabilidade.</p>
            </div>
        </div>
    </div>
</div>

<script>
    const imagem = document.getElementById('banner');
    const target = document.getElementById('targetbanner');

// Lista com os diferentes src e srcset
const imagens = [
    
    { src: 'https://i.imgur.com/gQ9S5Os.png', srcset: 'https://i.imgur.com/gQ9S5Os.png 1x, https://i.imgur.com/gQ9S5Os.png 2x', targetbanner: 'deposito' },
    { src: 'https://i.imgur.com/VilMcRl.png', srcset: 'https://i.imgur.com/VilMcRl.png 1x, https://i.imgur.com/VilMcRl.png 2x', targetbanner: 'indique' }
];

let currentIndex = 0;

// Função para alternar entre as imagens
function alternarImagens() {
    currentIndex = (currentIndex + 1) % imagens.length;
    imagem.src = imagens[currentIndex].src;
    imagem.srcset = imagens[currentIndex].srcset;
    target.setAttribute('data-target', imagens[currentIndex].targetbanner);

}

// Alterne as imagens a cada 5 segundos (5000 milissegundos)
setInterval(alternarImagens, 10000);
</script>