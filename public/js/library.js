/** Upraví text na porovnávanie: malé písmená, bez diakritiky a okrajových medzier. */
function normalizeText(text) {
    return text.trim().toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '');
}

/**
 * Jedna karta choreografie v knižnici.
 */
class LibraryCard {
    /** Načíta údaje karty z jej data-* atribútov. */
    constructor(element) {
        this.element = element;
        this.id = Number(element.dataset.id);
        this.name = element.dataset.name;
        this.author = element.dataset.author;
        this.duration = Number(element.dataset.duration);
        this.meta = element.querySelector('.card-meta');
        this.groups = element.querySelectorAll('.material-group');
    }

    /** Skryje nevyhovujúce materiály v skupine a vráti počet zobrazených. */
    filterGroup(group, text, section) {
        const sectionMatches = section === '' || group.dataset.section === section;
        const nameMatches = normalizeText(this.name).includes(text);
        let visible = 0;

        group.querySelectorAll('li').forEach((item) => {
            // ak sedí názov choreografie, ukážeme všetky jej materiály
            const textMatches = nameMatches || normalizeText(item.dataset.title).includes(text);
            item.hidden = !(sectionMatches && textMatches);
            if (!item.hidden) {
                visible++;
            }
        });

        group.hidden = visible === 0;
        return visible;
    }

    /** Použije filter na celú kartu a vráti, či ostala zobrazená. */
    applyFilter(text, author, section) {
        let files = 0;
        this.groups.forEach((group) => {
            files += this.filterGroup(group, text, section);
        });
        this.meta.textContent = `Počet súborov: ${files}`;

        const authorMatches = author === '' || this.author === author;
        // choreografia bez materiálov sa dá nájsť aspoň podľa názvu
        const nameMatches = section === '' && normalizeText(this.name).includes(text);
        this.element.hidden = !(authorMatches && (files > 0 || nameMatches));

        return !this.element.hidden;
    }
}


/**
 * Filtrovanie a triedenie choreografií v knižnici.
 */
class LibraryFilter {
    /** Nájde ovládacie prvky na stránke a začne počúvať udalosti. */
    constructor() {
        this.form = document.querySelector('#library-filters');
        this.textInput = document.querySelector('#filter-text');
        this.authorSelect = document.querySelector('#filter-author');
        this.sortSelect = document.querySelector('#filter-sort');
        this.sectionButtons = document.querySelectorAll('.toggle button');
        this.section = ''; // prázdne = hudba aj tanec
        this.count = document.querySelector('#library-count');
        this.container = document.querySelector('#library-cards');
        this.cards = Array.from(this.container.querySelectorAll('.card'), (element) => new LibraryCard(element));

        this.registerEvents();
        this.apply();
    }

    /** Priradí udalostiam metódy, ktoré sa pri nich vykonajú. */
    registerEvents() {
        this.textInput.addEventListener('input', () => this.apply());
        this.authorSelect.addEventListener('change', () => this.apply());
        this.sortSelect.addEventListener('change', () => this.apply());
        // Enter vo vyhľadávaní by inak odoslal formulár a obnovil stránku
        this.form.addEventListener('submit', (event) => event.preventDefault());

        this.sectionButtons.forEach((button) => {
            button.addEventListener('click', () => this.selectSection(button));
        });
    }

    /** Zapamätá si zvolenú zložku a zvýrazní jej tlačidlo. */
    selectSection(selectedButton) {
        this.section = selectedButton.dataset.section;
        this.sectionButtons.forEach((button) => {
            button.classList.toggle('active', button === selectedButton);
        });
        this.apply();
    }

    /** Zoradí karty v stránke podľa zvoleného kritéria. */
    sortCards() {
        const comparators = {
            newest: (a, b) => b.id - a.id,
            name: (a, b) => a.name.localeCompare(b.name, 'sk'),
            duration: (a, b) => a.duration - b.duration,
        };
        this.cards.sort(comparators[this.sortSelect.value]);
        // append existujúci prvok nekopíruje, iba ho presunie na koniec
        this.cards.forEach((card) => this.container.append(card.element));
    }

    /** Zoradí karty, použije filter a vypíše počet nájdených choreografií. */
    apply() {
        const text = normalizeText(this.textInput.value);
        const author = this.authorSelect.value;

        this.sortCards();
        const visibleCards = this.cards.filter((card) => card.applyFilter(text, author, this.section));
        this.count.textContent = visibleCards.length > 0
            ? `Počet choreografií: ${visibleCards.length}`
            : 'Nenašla sa žiadna choreografia.';
    }
}

new LibraryFilter();