function arataNr(button, nrtelefon) {
    // schimba txt cu nr tel
    button.innerHTML = '<i class="bi-telephone-outbound-fill me-1"></i> ' + nrtelefon;
    
    // schimba clasa ca sa arate ca o fost activat
    button.classList.remove('btn-info');
    button.classList.add('btn-success');
    
    // dezactivare buton dupa afisare
    button.onclick = null;
}

//buton de mers in sus
var mybutton = document.getElementById("btnTop");

window.onscroll = function() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        mybutton.style.display = "block";
    } else {
        mybutton.style.display = "none";
    }
};

mybutton.onclick = function() {
    window.scrollTo({top: 0, behavior: 'smooth'});
};

//pt like
function toggleLike(btn) {
    const icon = btn.querySelector('i');
    const text = btn.querySelector('span');
    
    if (icon.classList.contains('bi-heart')) {
        icon.classList.replace('bi-heart', 'bi-heart-fill');
        btn.classList.replace('btn-outline-danger', 'btn-danger');
        btn.style.color = "white";
        text.innerText = "Liked";
    } else {
        icon.classList.replace('bi-heart-fill', 'bi-heart');
        btn.classList.replace('btn-danger', 'btn-outline-danger');
        btn.style.color = "";
        text.innerText = "Like";
    }
}
//pt share
function sharePage(title) {
    if (navigator.share) {
        navigator.share({
            title: title,
            text: 'Ce parere ai de aceasta masina !',
            url: window.location.href
        }).then(() => {
            console.log('Succes!');
        }).catch((error) => console.log('Error sharing', error));
    } else {
        alert("Link-ul paginii a fost copiat: " + window.location.href);
        navigator.clipboard.writeText(window.location.href);
    }
}
//canvas
window.addEventListener('load', function() {
    const canvas = document.getElementById("logoCanvas");
    
    if (canvas) {
        const ctx = canvas.getContext("2d");


        ctx.font = "bold 50px Arial";
        ctx.strokeStyle = "#ffc107";
        const grad=ctx.createLinearGradient(0,0, 280,0);
        grad.addColorStop(0, "#2D3142");
        grad.addColorStop(1, "#4F5D75"); 
    
        ctx.textAlign = "center";   
        ctx.textBaseline = "middle";  
        ctx.fillStyle = grad;
        ctx.fillRect(10,10,480,180);
        ctx.strokeText("Despre Parcul Auto", canvas.width / 2, canvas.height / 2);
        ctx.strokeStyle='#4F5D75';
        ctx.lineWidth=5;
        ctx.strokeRect(0,0,500,200)
    }
});


