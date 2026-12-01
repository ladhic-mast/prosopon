let lgpdUrl = '';

let lgpdHtml = `
<div class="lgpd">
<div class="lgpd--left">
    Este site utiliza cookies apenas para otimizar a performance e não retém nenhuma informação do
    usuário.
</div>
<div class="lgpd--left">
    <button>Fechar</button>
</div>
</div>
`;


let lsContent = localStorage.getItem('lgpd');
if(!lsContent){
    document.body.innerHTML += lgpdHtml;

    let lgpdArea = document.querySelector('.lgpd');
    let lgpdButton = lgpdArea.querySelector('button');

    lgpdButton.addEventListener('click', async()=>{
        lgpdArea.remove();

        let result = await fetch(lgpdUrl);
        let json = await result.json();

        if(json.error != ''){
            let id = json.id;
            localStorage.setItem('lgpd', id);
        }

        localStorage.setItem('lgpd', '123');
    });
}
