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

switch (window.location.search.replace('?area=', '')) {
    case 'usuarios':
        listaElementos[1].click();
        break;
    case 'livros':
        listaElementos[2].click();
        break;
    case 'generos':
        listaElementos[3].click();
        break;
    case 'locacoes':
        listaElementos[4].click();
        break;
    default: 
        listaElementos[0].click();
        break;
}

function deletarConteudoMain() {
    for(let elemento of document.querySelector('main').children) {
        console.log(elemento)
        setTimeout(function (){elemento.remove()}, 250);
    }
}