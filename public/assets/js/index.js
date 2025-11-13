

    setTimeout(function() {
        let successMsg = document.getElementById('successMessage');
        if (successMsg) {
            successMsg.style.transition = 'opacity 0.5s ease';
            successMsg.style.opacity = '0';
            setTimeout(() => successMsg.remove(), 500); 
        }
    }, 5000);

