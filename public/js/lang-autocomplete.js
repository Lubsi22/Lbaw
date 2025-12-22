function initLanguageAutocomplete(inputId, resultsId, tagsId, fieldName, languagesData) {
    const input = document.getElementById(inputId);
    const resultsList = document.getElementById(resultsId);
    const tagsContainer = document.getElementById(tagsId);

    input.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        resultsList.innerHTML = ''; 
        
        if (query.length > 0) {
            const filtered = languagesData.filter(lang => 
                lang.name.toLowerCase().includes(query)
            ).slice(0, 10); 

            if (filtered.length > 0) {
                resultsList.style.display = 'block';
                
                filtered.forEach(lang => {
                    const li = document.createElement('li');
                    li.textContent = lang.name;
                    
                    li.addEventListener('click', () => {
                        addLanguageTag(lang.name, tagsContainer, fieldName, input);
                        resultsList.style.display = 'none';
                    });
                    
                    resultsList.appendChild(li);
                });
            } else {
                resultsList.style.display = 'none';
            }
        } else {
            resultsList.style.display = 'none';
        }
    });

    function addLanguageTag(langName, container, nameAttr, inputEl) {
        const existing = Array.from(container.querySelectorAll('input[type="hidden"]')).map(i => i.value);
        if (existing.includes(langName)) {
            inputEl.value = '';
            return;
        }

        const span = document.createElement('span');
        span.className = 'tag-badge';
        span.innerHTML = `${langName} <input type="hidden" name="${nameAttr}[]" value="${langName}">`;
        
        const removeBtn = document.createElement('span');
        removeBtn.className = 'remove-tag';
        removeBtn.innerHTML = '&times;';
        removeBtn.onclick = () => span.remove();
        
        span.appendChild(removeBtn);
        container.appendChild(span);
        inputEl.value = '';
    }

    document.addEventListener('click', function(e) {
        if (e.target !== input && e.target !== resultsList) {
            resultsList.style.display = 'none';
        }
    });
}