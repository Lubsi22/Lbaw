function animateValue(obj, start, end, duration) {
    let startTimestamp = null;

    const step = (timestamp) => {
        if (!startTimestamp) {
            startTimestamp = timestamp;
        }
            
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        let curr = Math.floor(progress * (end - start) + start);
        obj.innerHTML = curr.toString().padStart(3, '0');
        
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };

    window.requestAnimationFrame(step);
}

document.addEventListener('DOMContentLoaded', () => {
    const obj = document.getElementById("number");
    
    if (obj) {
        const finalNumber = parseInt(obj.textContent, 10);
        animateValue(obj, 0, finalNumber, 1200);
    }
});