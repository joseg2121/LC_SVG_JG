// auth_validation.js
// Validação cliente simples para formulários de autenticação
(function(){
    function isEmail(val){
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
    }

    function attach(form){
        if(!form) return;
        form.addEventListener('submit', function(e){
            var email = form.querySelector('input[type="email"]');
            var pwd = form.querySelector('input[type="password"]');
            var errors = [];
            if(email){
                if(!isEmail(email.value.trim())) errors.push('Email inválido.');
            }
            if(pwd){
                if(pwd.value.length < 6) errors.push('A senha deve ter pelo menos 6 caracteres.');
            }
            if(errors.length){
                e.preventDefault();
                // show errors in a small container inside the form
                var existing = form.querySelector('.auth-client-errors');
                if(existing) existing.parentNode.removeChild(existing);
                var div = document.createElement('div');
                div.className = 'auth-client-errors error-message';
                div.style.marginTop = '12px';
                div.innerHTML = errors.map(function(it){ return '<div>'+it+'</div>'; }).join('');
                form.insertBefore(div, form.firstChild);
                // focus first invalid
                if(email && !isEmail(email.value.trim())) email.focus();
                else if(pwd && pwd.value.length < 6) pwd.focus();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function(){
        attach(document.querySelector('form.auth-form'));
    });
})();
