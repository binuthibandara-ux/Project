document.addEventListener("DOMContentLoaded", () => {
    const stats = document.querySelectorAll(".stat-number");

    stats.forEach((stat) => {
        const target = parseInt(stat.innerText.replace("+", ""));
        
        if (isNaN(target)) return;

        let current = 0;
        const increment = target / 50;
        const speed = 30;

        const updateCounter = () => {
            if (current < target) {
                current += increment;
    
                stat.innerText = Math.ceil(current) + "+";
                setTimeout(updateCounter, speed);
            } 
            
            else {
                stat.innerText = target + "+";
            }
        };

        updateCounter();
    });
});