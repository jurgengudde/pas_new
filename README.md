# Podium aan Schouwen - WordPress sjabloon

Strak, clean en volledig customiseerbaar WordPress-sjabloon (GeneratePress-stijl, standalone dus geen parent theme nodig) met ingebouwde concertagenda, LaPosta-nieuwsbriefintegratie, Wicket-ticketing en een productie-plugin.

## Structuur

```
wp-content/
  themes/podium-aan-schouwen/   # het thema
  plugins/pash-productie/       # productie-plugin
```

## Installatie

1. Upload `wp-content/themes/podium-aan-schouwen` naar `wp-content/themes/` of upload de map als ZIP via **Weergave > Thema's > Toevoegen**.
2. Upload `wp-content/plugins/pash-productie` naar `wp-content/plugins/` en activeer de plugin.
3. Activeer het thema **Podium aan Schouwen**.

## Customizer (Weergave > Aanpassen)

- **Ontwerp**: achtergrondkleur, tekstkleur, accentkleur, secundaire kleur, lijnkleur, contentbreedte, tekstgrootte
- **Concertagenda**: aantal concerten op homepage, agenda-pagina koppelen
- **Integraties**: LaPosta API-sleutel + lijst-ID (of embed-URL), standaard Wicket-ticketpagina, footertekst

## Concertagenda

- Custom post type **Concerten** (`/agenda/`) met velden: datum, deuren open, aanvang, zaal, prijs, Wicket-URL, ticketstatus
- Homepage toont automatisch de eerstvolgende concerten
- Shortcode `[agenda aantal="12"]` (gebruik `verleden="ja"` om ook afgelopen concerten te tonen)

## LaPosta nieuwsbrief

- Shortcode `[nieuwsbrief]` op een pagina (bijv. "Nieuwsbrief")
- Aanmelding loopt via de LaPosta API (`api.laposta.nl/v2/member`) met de API-sleutel uit de Customizer
- Zonder API-sleutel: plak de LaPosta embed-URL in de Customizer, dan wordt het gehoste formulier getoond

## Wicket tickets

- Per concert een eigen Wicket-URL instelbaar; zonder URL valt het thema terug op de standaard URL uit de Customizer
- Ticketknop verschijnt automatisch op concertkaarten en -detailpagina's
- Shortcode `[wicket_button url="https://..." label="Koop tickets"]`

## Productie-plugin (`pash-productie`)

- CPT **Producties** gekoppeld aan een concert: load-in, soundcheck, crew, rider, hospitality, status
- Overzicht in de admin met kolommen; front-end via shortcode `[productie]` (alleen zichtbaar voor ingelogde medewerkers), bijv. `[productie concert="123"]`

## Bestandenoverzicht thema

| Bestand | Doel |
|---|---|
| `style.css` | Thema-header + alle basisstyling (CSS-variabelen) |
| `functions.php` | Setup, Customizer, CPT concertagenda, meta box, shortcodes, LaPosta AJAX |
| `header.php` / `footer.php` | Kop- en voettekst met menu's |
| `front-page.php` | Homepage met agenda-overzicht |
| `archive-concert.php` | Volledige agenda |
| `single-concert.php` | Concertdetail met meta en Wicket-knop |
| `template-parts/concert-grid.php` | Herbruikbaar concertkaart-rooster |
| `assets/js/laposta.js` | AJAX-aanmelding nieuwsbrief |
