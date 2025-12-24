function createDrop() {
    const drop = document.createElement("img");
    drop.src = "images/blood-drop.png";
    drop.className = "blood-drop";

    drop.style.left = Math.random() * 100 + "vw";
    drop.style.animationDuration = (5 + Math.random() * 5) + "s";
    drop.style.opacity = Math.random() * 0.4 + 0.4;

    document.body.appendChild(drop);

    setTimeout(() => {
        drop.remove();
    }, 25000);
}

setInterval(createDrop, 300);
