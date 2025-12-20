function initLocationAutocomplete(inputId, resultsId, hiddenLatId, hiddenLngId) {
    const input = document.getElementById(inputId);
    const resultsList = document.getElementById(resultsId);
    const latInput = document.getElementById(hiddenLatId);
    const lngInput = document.getElementById(hiddenLngId);
    
    let timeoutId;

    input.addEventListener('input', function() {
        const query = this.value;

        // Clear previous timeout (Debounce)
        clearTimeout(timeoutId);

        if (query.length < 3) {
            resultsList.style.display = 'none';
            return;
        }

        // Wait 500ms before making the request
        timeoutId = setTimeout(() => {
            fetchAddress(query);
        }, 500);
    });

    function fetchAddress(query) {
        // Nominatim API endpoint
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5`;

        fetch(url, {
            headers: {
                'User-Agent': 'Joblens' 
            }
        })
        .then(response => response.json())
        .then(data => {
            resultsList.innerHTML = ''; // Clear old results
            
            if (data.length > 0) {
                resultsList.style.display = 'block';
                
                data.forEach(place => {
                    const li = document.createElement('li');
                    li.textContent = place.display_name;
                    
                    li.addEventListener('click', () => {
                        input.value = place.display_name; // Fill input
                        
                        // Fill hidden coordinates if they exist
                        if (latInput) latInput.value = place.lat;
                        if (lngInput) lngInput.value = place.lon;
                        
                        resultsList.style.display = 'none'; // Hide list
                    });
                    
                    resultsList.appendChild(li);
                });
            } else {
                resultsList.style.display = 'none';
            }
        })
        .catch(err => console.error('Error fetching location:', err));
    }

    // Hide list if user clicks outside
    document.addEventListener('click', function(e) {
        if (e.target !== input && e.target !== resultsList) {
            resultsList.style.display = 'none';
        }
    });
}