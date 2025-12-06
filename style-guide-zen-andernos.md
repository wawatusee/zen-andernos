
# 🧾 Documentation CSS – Base Zen Andernos

Ce fichier décrit la structure et les choix faits dans `style.css` pour le site de l'association zen-andernos. Il s'agit d'une base propre, indépendante , pensée pour la clarté, la réutilisabilité, et une adaptation fidèle à l'identité graphique partagée.

---

## 1. 🎨 Variables CSS (`:root`)

Toutes les couleurs, typographies, tailles, espacements sont centralisés dans `:root`.

### Couleurs
```css
--color-primary: #1000d6;       /* Bleu vif zen-andernos */
--color-accent:  #EC6C1D;       /* Orange accent dynamique */
--color-text:    #222222;       /* Texte principal sombre */
--color-muted:   #7A7A7A;       /* Texte secondaire/grisé */
--color-bg:      #f9f9f9;       /* Fond général clair */
--color-white:   #ffffff;       /* Blanc pur */
```

### Typographies
```css
--font-base:     "Roboto", sans-serif;         /* Corps de texte moderne */
--font-title:    "Bebas Neue", sans-serif;     /* Titres impactants */
--font-alt:      "Roboto Slab", serif;         /* Alternatif pour blockquotes */
```

### Tailles et espacements
Déclinés en `xs / sm / md / lg / xl` pour plus de souplesse :
```css
--fs-sm: 1rem;        /* Texte courant */
--fs-lg: 2rem;        /* h2 */
--fs-xl: 3rem;        /* h1 */
--spacing-sm: 1rem;
--spacing-lg: 4rem;
```

---

## 2. 🔁 Reset minimal

Pas de reset complet, mais :
- `box-sizing: border-box` pour tous les éléments
- `margin` et `padding` à 0
- `scroll-behavior: smooth` pour les ancres

---

## 3. 🧠 Typographie

### Titres
- Tous les titres (`h1` → `h4`) utilisent `--font-title`
- Couleur bleue principale
- Marges et tailles adaptées à leur rôle

### Paragraphes
- `p` utilise `--font-base`
- Interligne 1.6 pour lisibilité
- Marges basses cohérentes

### Autres éléments
- `a` : bleu primaire, hover orange
- `strong` : gras
- `em` : italique
- `blockquote` : bord gauche orange, texte en `Roboto Slab`, couleur grisée

---

## 4. 🧱 Layout

### `.container`
- Largeur max 1200px
- Centré
- Padding horizontal

### `.section`
- Padding vertical important pour séparer les blocs

---

## 5. 👟 Header & Footer

- Fond bleu primaire
- Texte blanc
- Liens blancs en gras, accent en hover

---

## 6. 📱 Responsive

À partir de 768px :
- Réduction des tailles de `h1`, `h2`, `h3` pour garder la lisibilité mobile

---

## 7. 🧩 Utilitaires (facultatifs)

Quelques classes pratiques :
```css
.text-center
.mt-md
.mb-md
.bg-primary
```

---

## 📌 Prochaines étapes possibles

- Ajouter des boutons (`.btn-primary`, `.btn-outline`)
- Intégrer un système de grille CSS
- Définir les composants communs : cartes, formulaires, bandeaux
