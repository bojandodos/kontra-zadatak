# WordPress Custom Block Theme – Zadatak

Ovo je custom WordPress **Block Theme** izrađen prema zadatku.  
Tema uključuje strukturiran Gutenberg layout, globalne template part-ove (Header/Footer) i interaktivnu sekciju **"Give me jokes"** implementiranu pomoću **WP AJAX + JavaScript fetch**.

## 🖥️ Funkcionalnosti

### ✔ Gutenberg + Block Tema

- Svi layouti i sekcije izrađeni su pomoću Gutenberg blokova.
- Header i Footer definirani su kao globalni template partovi.
- Homepage koristi zadani template (`index.html`).

### ✔ Sekcija **"Give me jokes"**

Implementirano pomoću:

- **WP AJAX** (admin-ajax.php)
- **wp_remote_get** → dohvaćanje API-ja: `https://official-joke-api.appspot.com/random_ten`
- Dinamička lista šala (setup + punchline)
- Automatski generirani filteri prema tipu šale
- “Give me more jokes”:
  - dodaje nove šale bez brisanja postojećih
  - resetira filtere
  - automatski dodaje nove tipove u filter listu
