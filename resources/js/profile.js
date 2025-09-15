document.addEventListener("DOMContentLoaded", function () {
    const addNewsButton = document.querySelector('.add__news');
    const popupBlur = document.getElementById('popupBlur');
    const closeModalBtn = document.getElementById('closeModal');

    addNewsButton.addEventListener('click', function () {
        popupBlur.style.display = 'flex';
        addNewsButton.classList.add('hide');
    });

    closeModalBtn.addEventListener('click', function () {
        popupBlur.style.display = 'none';
        addNewsButton.classList.remove('hide');
    });

    // Закрытие по клику вне модалки
    popupBlur.addEventListener('click', function(e) {
        if (e.target === popupBlur) {
            popupBlur.style.display = 'none';
            addNewsButton.classList.remove('hide');
        }
    });
});
