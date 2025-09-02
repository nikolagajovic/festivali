<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FestivaliApp')</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .main-container {
            flex: 1;
        }
    </style>
</head>
<body data-base-url="{{ route('karte.create') }}">

 
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('app.index') }}">FestivaliApp</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('karte.create') }}" id="dodajKartuLink">Dodaj Kartu</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container-fluid main-container mt-4">
        
    
        @yield('content')

    </div>


    <footer class="bg-dark text-white text-center p-3 mt-auto">
        Najviše potrošio: <strong>{{ $topSpenderName ?? 'Nema podataka' }}</strong>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lG5k9J0f6ZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w" crossorigin="anonymous"></script>

   <script>
    document.addEventListener('DOMContentLoaded', function() {
        const godinaSelect = document.getElementById('godina');
        const festivalSelect = document.getElementById('festival');
        const danSelect = document.getElementById('dan');
        const listaPosetioca = document.getElementById('listaPosetioca');
        const istorijaPosetaBody = document.getElementById('istorijaPosetaBody');
        const pretragaInput = document.getElementById('pretraga');
        const dodajKartuLink = document.getElementById('dodajKartuLink');
        const baseUrl = "{{ route('karte.create') }}";


        godinaSelect.addEventListener('change', async function() {
            const year = this.value;

            resetSelect(festivalSelect, 'Prvo izaberi godinu');
            resetSelect(danSelect, 'Prvo izaberi festival');
            listaPosetioca.innerHTML = '';
            // Resetujemo i tabelu sa porukom
            istorijaPosetaBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Izaberite posetioca sa liste levo.</td></tr>';

            if (year) {
                try {
                    const response = await fetch(`/api/festivals/${year}`);
                    if (!response.ok) throw new Error('Greška pri učitavanju festivala.');
                    const festivals = await response.json();
                    festivalSelect.disabled = false;
                    updateSelect(festivalSelect, festivals, 'Izaberi festival', 'idFestivala', 'naziv');
                } catch (error) {
                    console.error(error);
                    alert(error.message);
                }
            }
        });

        festivalSelect.addEventListener('change', async function() {
            const festivalId = this.value;
            const year = godinaSelect.value;

            resetSelect(danSelect, 'Prvo izaberi festival');
            listaPosetioca.innerHTML = '';
            istorijaPosetaBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Izaberite posetioca sa liste levo.</td></tr>';

            if (festivalId && year) {
                try {
                    const response = await fetch(`/api/days/${festivalId}/${year}`);
                    if (!response.ok) throw new Error('Greška pri učitavanju dana.');
                    const days = await response.json();
                    danSelect.disabled = false;
                    updateSelect(danSelect, days.map(d => ({ id: d, name: `Dan ${d}` })), 'Izaberi dan', 'id', 'name');
                } catch (error) {
                    console.error(error);
                    alert(error.message);
                }
            }
        });

        danSelect.addEventListener('change', async function() {
            const day = this.value;
            const festivalId = festivalSelect.value;
            const year = godinaSelect.value;

            listaPosetioca.innerHTML = '';
            istorijaPosetaBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Izaberite posetioca sa liste levo.</td></tr>';

            if (day && festivalId && year) {
                try {
                    const response = await fetch(`/api/visitors/${festivalId}/${year}/${day}`);
                    if (!response.ok) throw new Error('Greška pri učitavanju posetilaca.');
                    const visitors = await response.json();

                    listaPosetioca.innerHTML = '';
                    
                    if (visitors.length > 0) {
                        visitors.forEach(visitor => {
                            const li = document.createElement('li');
                            li.className = 'list-group-item list-group-item-action'; 
                            li.textContent = visitor.ime;
                            li.dataset.id = visitor.idPosetioca;
                            li.style.cursor = 'pointer'; 
                            listaPosetioca.appendChild(li);
                        });
                    } else {
        
                        listaPosetioca.innerHTML = '<li class="list-group-item text-muted">Nema posetilaca za izabrani dan.</li>';
                    }
                } catch (error) {
                    console.error(error);
                    alert(error.message);
                }
            }
        });

        pretragaInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase().trim();
            const items = listaPosetioca.getElementsByTagName('li');

            for (let i = 0; i < items.length; i++) {
                const text = items[i].textContent.toLowerCase();
                if (text.includes(filter)) {
                    items[i].style.display = '';
                } else {
                    items[i].style.display = 'none';
                }
            }
        });

        let aktivniPosetilac = null;

        listaPosetioca.addEventListener('click', async function(e) {
            if (e.target && e.target.tagName === "LI") {
                const visitorId = e.target.dataset.id;

                if(aktivniPosetilac) {
                    aktivniPosetilac.classList.remove('active');
                }
                e.target.classList.add('active');
                aktivniPosetilac = e.target;

                istorijaPosetaBody.innerHTML = '<tr><td colspan="4" class="text-center">Učitavanje...</td></tr>';

                try {
                    const response = await fetch(`/api/visitor-history/${visitorId}`);
                    if (!response.ok) throw new Error('Greška pri učitavanju istorije.');
                    const history = await response.json();

                    istorijaPosetaBody.innerHTML = '';
                    if (history.length > 0) {
                        history.forEach(item => {
                            const red = document.createElement('tr');
                            red.innerHTML = `
                                <td>${item.naziv}</td>
                                <td>${item.godina}</td>
                                <td>${item.dan}</td>
                                <td>${item.cena}</td>
                            `; 
                            istorijaPosetaBody.appendChild(red);
                        });
                    } else {
                        istorijaPosetaBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Ovaj posetilac nema istoriju poseta.</td></tr>';
                    }
                } catch (error) {
                    console.error(error);
                    istorijaPosetaBody.innerHTML = `<tr><td colspan="4" class="text-center text-danger">${error.message}</td></tr>`;
                }
            }
        });

        // --- Listener za promenu linka ---
        godinaSelect.addEventListener('change', function() {
            const selectedYear = this.value;
            if (selectedYear) {
                dodajKartuLink.href = `${baseUrl}/${selectedYear}`;
            } else {
                dodajKartuLink.href = baseUrl;
            }
        });

        function resetSelect(selectElement, defaultText) {
            selectElement.innerHTML = `<option value="">${defaultText}</option>`;
            selectElement.disabled = true;
        }

        function updateSelect(selectElement, data, defaultText, valueKey, textKey) {
            selectElement.innerHTML = `<option value="">${defaultText}</option>`;
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item[valueKey] !== undefined ? item[valueKey] : item;
                option.textContent = item[textKey] !== undefined ? item[textKey] : item;
                selectElement.appendChild(option);
            });
        }
    });
</script>
</body>

</html>
