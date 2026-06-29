document.addEventListener('DOMContentLoaded', function() {
    const burgerBtn = document.getElementById('burgerBtn');
    const closeMenuBtn = document.getElementById('closeMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const contactBtn = document.getElementById('contactBtn');
    const contactBtnMobile = document.getElementById('contactBtnMobile');
    const poetryForm = document.getElementById('poetryForm');
    const submitBtn = document.getElementById('submitBtn');
    const spinner = document.getElementById('spinner');
    const formMessage = document.getElementById('formMessage');
    const registrationResult = document.getElementById('registrationResult');
    const resultLogin = document.getElementById('resultLogin');
    const resultPassword = document.getElementById('resultPassword');
    const resultProfileLink = document.getElementById('resultProfileLink');
    const resultCloseBtn = document.getElementById('resultCloseBtn');
    const profileLink = document.getElementById('profileLink');
    const profileLinkMobile = document.getElementById('profileLinkMobile');
    
    const API_BASE = 'backend/index.php';
    
    // Проверка авторизации
    function checkAuth() {
        const login = localStorage.getItem('userLogin');
        const password = localStorage.getItem('userPassword');
        const name = localStorage.getItem('userName');
        
        if (login && password) {
            profileLink.style.display = 'block';
            profileLinkMobile.style.display = 'block';
            
            fetch(`${API_BASE}?action=profile`, {
                headers: {
                    'Authorization': 'Basic ' + btoa(login + ':' + password)
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.id) {
                    profileLink.href = `/profile.php?id=${data.id}`;
                    profileLinkMobile.href = `/profile.php?id=${data.id}`;
                    if (name) {
                        profileLink.innerHTML = `<i class="fas fa-user"></i> ${name}`;
                        profileLinkMobile.innerHTML = `<i class="fas fa-user"></i> ${name}`;
                    }
                }
            })
            .catch(() => {});
        }
    }
    checkAuth();
    
    // Мобильное меню
    burgerBtn.addEventListener('click', function() {
        mobileMenu.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    closeMenuBtn.addEventListener('click', closeMobileMenu);
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });
    function closeMobileMenu() {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
    
    // Галерея
    let currentSlide = 0;
    const gallerySlides = document.querySelectorAll('.gallery-slide');
    const galleryDots = document.querySelectorAll('.gallery-dot');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    const totalSlides = gallerySlides.length;
    
    function showGallerySlide(index) {
        gallerySlides.forEach(slide => {
            slide.style.display = 'none';
            slide.classList.remove('active');
        });
        galleryDots.forEach(dot => dot.classList.remove('active'));
        gallerySlides[index].style.display = 'block';
        setTimeout(() => gallerySlides[index].classList.add('active'), 10);
        galleryDots[index].classList.add('active');
        currentSlide = index;
    }
    
    function nextGallerySlide() {
        showGallerySlide((currentSlide + 1) % totalSlides);
    }
    function prevGallerySlide() {
        showGallerySlide((currentSlide - 1 + totalSlides) % totalSlides);
    }
    
    let galleryInterval = setInterval(nextGallerySlide, 5000);
    function resetGalleryInterval() {
        clearInterval(galleryInterval);
        galleryInterval = setInterval(nextGallerySlide, 5000);
    }
    
    prevBtn.addEventListener('click', () => { prevGallerySlide(); resetGalleryInterval(); });
    nextBtn.addEventListener('click', () => { nextGallerySlide(); resetGalleryInterval(); });
    galleryDots.forEach((dot, index) => {
        dot.addEventListener('click', () => { showGallerySlide(index); resetGalleryInterval(); });
    });
    
    const galleryContainer = document.querySelector('.gallery-container');
    if (galleryContainer) {
        galleryContainer.addEventListener('mouseenter', () => clearInterval(galleryInterval));
        galleryContainer.addEventListener('mouseleave', resetGalleryInterval);
    }
    
    // Отправка формы
    poetryForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        submitBtn.disabled = true;
        spinner.classList.remove('hidden');
        formMessage.className = 'form-message';
        formMessage.textContent = '';
        registrationResult.classList.add('hidden');
        
        const formData = {
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            title: document.getElementById('title').value.trim(),
            poem: document.getElementById('poem').value.trim(),
            period: document.getElementById('period').value,
            agree: document.getElementById('agree').checked ? 1 : 0,
            newsletter: document.getElementById('newsletter').checked ? 1 : 0
        };
        
        try {
            const response = await fetch(`${API_BASE}?action=submit`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (response.ok) {
                formMessage.textContent = '✅ ' + result.message;
                formMessage.classList.add('success');
                
                if (result.login && result.password) {
                    resultLogin.textContent = result.login;
                    resultPassword.textContent = result.password;
                    resultProfileLink.href = result.profile_url;
                    registrationResult.classList.remove('hidden');
                    
                    localStorage.setItem('userLogin', result.login);
                    localStorage.setItem('userPassword', result.password);
                    
                    profileLink.href = result.profile_url;
                    profileLinkMobile.href = result.profile_url;
                    profileLink.style.display = 'block';
                    profileLinkMobile.style.display = 'block';
                }
                
                poetryForm.reset();
            } else {
                if (result.errors) {
                    formMessage.innerHTML = '❌ ' + Object.values(result.errors).join('<br>');
                } else if (result.error) {
                    formMessage.textContent = '❌ ' + result.error;
                    if (result.login) {
                        formMessage.innerHTML += `<br><br><strong>Ваш логин:</strong> ${result.login}<br>
                            <a href="${result.profile_url}" target="_blank">Перейти в профиль</a>`;
                    }
                } else {
                    formMessage.textContent = '❌ Ошибка отправки';
                }
                formMessage.classList.add('error');
            }
        } catch (error) {
            formMessage.textContent = '❌ Ошибка соединения с сервером';
            formMessage.classList.add('error');
        } finally {
            submitBtn.disabled = false;
            spinner.classList.add('hidden');
            setTimeout(() => {
                formMessage.textContent = '';
                formMessage.className = 'form-message';
            }, 10000);
        }
    });
    
    resultCloseBtn.addEventListener('click', function() {
        registrationResult.classList.add('hidden');
    });
    
    function showContactInfo() {
        formMessage.textContent = '📧 Для связи с нами используйте форму выше или напишите на poetry@example.com';
        formMessage.classList.add('success');
        setTimeout(() => {
            formMessage.textContent = '';
            formMessage.className = 'form-message';
        }, 5000);
    }
    
    contactBtn.addEventListener('click', showContactInfo);
    contactBtnMobile.addEventListener('click', function() {
        showContactInfo();
        closeMobileMenu();
    });
    
    // Плавная прокрутка
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
                if (mobileMenu.classList.contains('active')) closeMobileMenu();
            }
        });
    });
    
    // Анимация при прокрутке
    function checkScroll() {
        document.querySelectorAll('.collection-card, .table-section, .form-section').forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            if (elementTop < window.innerHeight - 100) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }
    
    document.querySelectorAll('.collection-card, .table-section, .form-section').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });
    
    window.addEventListener('scroll', checkScroll);
    window.addEventListener('load', checkScroll);
    
    // Инициализация
    showGallerySlide(0);
    checkScroll();
    
    // Загрузка сохранённых данных
    const savedTitle = localStorage.getItem('lastPoemTitle');
    const savedAuthor = localStorage.getItem('lastPoemAuthor');
    if (savedTitle) document.getElementById('title').value = savedTitle;
    if (savedAuthor) document.getElementById('name').value = savedAuthor;
    
    // Убираем nojs флаг (JS работает)
    const nojsInput = document.querySelector('input[name="nojs"]');
    if (nojsInput) nojsInput.remove();
    
    console.log('📚 Поэтический сборник загружен!');
});