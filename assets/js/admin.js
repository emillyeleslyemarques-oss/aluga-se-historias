const sidebar = document.getElementById("sidebar");
let listaElementos = sidebar.getElementsByTagName('li');
let tamanhoLista = listaElementos.length;

for (let itemElemento of listaElementos) {
    itemElemento.addEventListener('click', () => {
        let subElemento = itemElemento.querySelector('a');
        for (let indice = 0; indice < tamanhoLista; indice++) {
            if (!listaElementos[indice].classList.contains('nav-item')) continue;
            listaElementos[indice].removeAttribute('class');
            let subElementoLista = listaElementos[indice].querySelector('a');
            subElementoLista.classList.add('text-secondary');
            subElementoLista.classList.remove('active');
            break
        }
        
        itemElemento.setAttribute('class', 'nav-item');
        subElemento.classList.add('active');
        subElemento.classList.remove('text-secondary');
    });
}

const areaAtual = new URLSearchParams(window.location.search).get('area') || 'inicio';
const itemAreaAtual = Array.from(listaElementos).find((item) => {
    const link = item.querySelector('a');
    return link && link.getAttribute('href') === `/admin/index.php?area=${areaAtual}`;
});

(itemAreaAtual || listaElementos[0]).click();

function deletarConteudoMain() {
    for(let elemento of document.querySelector('main').children) {
        console.log(elemento)
        setTimeout(function (){elemento.remove()}, 500);
    }
}

