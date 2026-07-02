// Генерация цветовой палитры через API
async function generatePalette() {
    const btn = document.querySelector('.palette-generator__btn');
    const input = document.querySelector('.palette-generator__input');
    const resultContainer = document.querySelector('.palette-generator__result');
    
    if (!resultContainer) return;

    const keyword = input ? input.value.trim() : '';
    const queryKeyword = keyword.length > 2 ? keyword : 'aesthetic';

    if (btn) { btn.disabled = true; btn.textContent = 'Генерация...'; }

    try {
        const res = await fetch(`api/color_proxy.php?keyword=${encodeURIComponent(queryKeyword)}`);
        if (!res.ok) throw new Error('Ошибка сети');
        
        const data = await res.json();
        if (!data || !data.colors || !Array.isArray(data.colors)) throw new Error('Некорректный ответ API');

        const colors = data.colors.map(c => {
            if (typeof c === 'string') return c;
            if (c.hex) return c.hex;
            if (c.value) return c.value;
            return '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0');
        });
        
        renderPalette(colors, resultContainer);
    } catch (err) {
        console.error('Ошибка генерации:', err);
        const fallbackColors = Array.from({length: 5}, () => 
            '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0')
        );
        renderPalette(fallbackColors, resultContainer);
    } finally {
        if (btn) { btn.disabled = false; btn.textContent = 'сгенерировать'; }
    }
}

// Отрисовка палитры в DOM
function renderPalette(colors, container) {
    container.innerHTML = ''; 
    
    colors.forEach(color => {
        const colorBlock = document.createElement('div');
        colorBlock.className = 'palette-color'; 
        colorBlock.style.backgroundColor = color;
        
        const codeSpan = document.createElement('span');
        codeSpan.className = 'color-code'; 
        codeSpan.textContent = color;
        
        colorBlock.style.cursor = 'pointer';
        colorBlock.onclick = () => {
            navigator.clipboard.writeText(color);
            const originalText = codeSpan.textContent;
            codeSpan.textContent = 'Скопировано!';
            setTimeout(() => codeSpan.textContent = originalText, 1000);
        };

        colorBlock.appendChild(codeSpan);
        container.appendChild(colorBlock);
    });
}

// Инициализация обработчика кнопки
document.addEventListener('DOMContentLoaded', () => {
    const genBtn = document.querySelector('.palette-generator__btn');
    if (genBtn) genBtn.addEventListener('click', generatePalette);
});