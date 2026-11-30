(() => {
  'use strict';

  const slider = document.querySelector('[data-pc-slider]');
  if (slider) {
    const slides = Array.from(slider.querySelectorAll('[data-pc-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-pc-dot]'));
    const previous = slider.querySelector('[data-pc-prev]');
    const next = slider.querySelector('[data-pc-next]');
    let current = 0;

    const showSlide = (index) => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        const active = i === current;
        slide.hidden = !active;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-label', `${i + 1} de ${slides.length}`);
      });
      dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
      if (previous) previous.disabled = current === 0;
      if (next) next.textContent = current === slides.length - 1 ? 'Recomeçar ↻' : 'Próxima →';
    };

    previous?.addEventListener('click', () => showSlide(current - 1));
    next?.addEventListener('click', () => showSlide(current + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
    showSlide(0);
  }

  const game = document.getElementById('pc-descarte-game');
  if (game) {
    const missions = [
      {
        question: 'Onde descartar um absorvente externo descartável usado?',
        options: ['No lixo, embrulhado', 'No vaso sanitário'],
        correct: 0,
        explanation: 'Isso mesmo! Enrole o produto na embalagem ou em papel e coloque no lixo. Não jogue no vaso sanitário.'
      },
      {
        question: 'O que fazer com uma calcinha menstrual reutilizável?',
        options: ['Lavar e secar conforme as instruções', 'Guardar úmida dentro da bolsa'],
        correct: 0,
        explanation: 'Produtos reutilizáveis precisam de higienização e secagem corretas. Siga as instruções do fabricante.'
      },
      {
        question: 'Antes e depois de trocar o produto menstrual, o que é importante fazer?',
        options: ['Higienizar as mãos', 'Usar perfume íntimo'],
        correct: 0,
        explanation: 'Higienizar as mãos ajuda a reduzir a transferência de germes. Perfumes íntimos não são necessários.'
      }
    ];
    const title = document.getElementById('pc-descarte-title');
    const question = document.getElementById('pc-descarte-question');
    const options = document.getElementById('pc-descarte-options');
    const feedback = document.getElementById('pc-descarte-feedback');
    const next = document.getElementById('pc-descarte-next');
    let index = 0;
    let score = 0;
    let answered = false;
    let finished = false;

    const renderMission = () => {
      const mission = missions[index];
      title.textContent = `Missão ${index + 1} de ${missions.length}`;
      question.textContent = mission.question;
      feedback.hidden = true;
      feedback.textContent = '';
      next.hidden = true;
      next.textContent = 'Próxima missão';
      answered = false;
      finished = false;
      options.replaceChildren();
      mission.options.forEach((label, optionIndex) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.addEventListener('click', () => answer(optionIndex));
        options.appendChild(button);
      });
    };

    const answer = (optionIndex) => {
      if (answered || finished) return;
      answered = true;
      const mission = missions[index];
      const correct = optionIndex === mission.correct;
      if (correct) score += 1;
      Array.from(options.querySelectorAll('button')).forEach((button, i) => {
        button.disabled = true;
        if (i === mission.correct) button.dataset.correctAnswer = 'true';
      });
      feedback.textContent = `${correct ? 'Muito bem!' : 'Vamos aprender juntas.'} ${mission.explanation}`;
      feedback.hidden = false;
      next.hidden = false;
      next.textContent = index === missions.length - 1 ? 'Ver resultado' : 'Próxima missão';
    };

    next?.addEventListener('click', () => {
      if (finished) {
        index = 0;
        score = 0;
        renderMission();
        return;
      }
      if (!answered) return;
      if (index < missions.length - 1) {
        index += 1;
        renderMission();
        return;
      }
      finished = true;
      title.textContent = 'Missão concluída!';
      question.textContent = `Você acertou ${score} de ${missions.length}. Cada cuidado aprendido ajuda a fazer escolhas com mais segurança.`;
      options.replaceChildren();
      feedback.textContent = score === 3 ? 'Conquista desbloqueada: Guardiã do cuidado. Parabéns!' : 'Conquista de participação desbloqueada. Você pode tentar novamente quando quiser.';
      feedback.hidden = false;
      next.textContent = 'Jogar novamente';
      next.hidden = false;
      try {
        const key = 'velary_descarte_progresso_v1';
        const saved = JSON.parse(localStorage.getItem(key) || '{}');
        const today = new Date();
        const date = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;
        const best = saved.date === date ? Math.max(Number(saved.best || 0), score) : score;
        localStorage.setItem(key, JSON.stringify({ date, best, completed: true }));
      } catch { /* o jogo continua funcionando mesmo sem armazenamento local */ }
    });

    renderMission();
  }
})();
