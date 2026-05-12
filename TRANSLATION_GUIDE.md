# Guia de Tradução do Sistema

## Sistema de Tradução Implementado

O sistema agora possui suporte completo para **Português (PT)** e **Inglês (EN)** com alternância dinâmica.

### Componentes Criados

1. **LanguageService** (`frontend/src/app/core/services/language.service.ts`)
   - Gerencia o idioma atual
   - Armazena preferência no localStorage
   - Fornece método `translate()` para obter traduções
   - Observable `language$` para reagir a mudanças de idioma

2. **TranslatePipe** (`frontend/src/app/shared/pipes/translate.pipe.ts`)
   - Pipe Angular para usar nos templates
   - Uso: `{{ 'chave.traducao' | translate }}`

3. **Botão de Idioma** (Layout Component)
   - Localizado no topbar ao lado do botão de tema
   - Mostra "PT" ou "EN" dependendo do idioma atual
   - Alterna entre português e inglês ao clicar

---

## Como Usar as Traduções

### No Template HTML

```html
<!-- Usando o pipe translate -->
<h1>{{ 'dashboard.title' | translate }}</h1>
<p>{{ 'dashboard.subtitle' | translate }}</p>
<button>{{ 'common.search' | translate }}</button>
```

### No TypeScript

```typescript
import { LanguageService } from '../../core/services/language.service';

constructor(private languageService: LanguageService) {}

getTranslation() {
  const text = this.languageService.translate('dashboard.title');
  console.log(text); // "Painel de Controlo" ou "Dashboard"
}

// Obter idioma atual
getCurrentLang() {
  const lang = this.languageService.getCurrentLanguage();
  console.log(lang); // "pt" ou "en"
}

// Mudar idioma programaticamente
changeLanguage() {
  this.languageService.setLanguage('en');
}
```

---

## Chaves de Tradução Disponíveis

### Common (Comum)
- `common.loading` - "A carregar..." / "Loading..."
- `common.error` - "Erro" / "Error"
- `common.success` - "Sucesso" / "Success"
- `common.search` - "Pesquisar" / "Search"
- `common.cancel` - "Cancelar" / "Cancel"
- `common.save` - "Guardar" / "Save"
- `common.delete` - "Eliminar" / "Delete"

### Navigation (Navegação)
- `nav.dashboard` - "Painel de Controlo" / "Dashboard"
- `nav.weather` - "Previsão" / "Weather"
- `nav.favorites` - "Favoritos" / "Favorites"
- `nav.history` - "Histórico" / "History"
- `nav.logout` - "Sair" / "Logout"

### Dashboard
- `dashboard.title` - "Painel de Controlo" / "Dashboard"
- `dashboard.subtitle` - "Visão geral do clima e atividade recente"
- `dashboard.searchWeather` - "Pesquisar Clima" / "Search Weather"
- `dashboard.favorites` - "Localizações Favoritas" / "Favorite Locations"
- `dashboard.recentSearches` - "Pesquisas Recentes" / "Recent Searches"

### Weather (Clima)
- `weather.title` - "Previsão Meteorológica" / "Weather Forecast"
- `weather.subtitle` - "Pesquise o clima de qualquer cidade do mundo"
- `weather.searchPlaceholder` - "Pesquisar cidade..."
- `weather.addToFavorites` - "Adicionar aos Favoritos" / "Add to Favorites"
- `weather.humidity` - "Humidade" / "Humidity"
- `weather.windSpeed` - "Velocidade do Vento" / "Wind Speed"
- `weather.pressure` - "Pressão" / "Pressure"
- `weather.visibility` - "Visibilidade" / "Visibility"

### Favorites (Favoritos)
- `favorites.title` - "Localizações Favoritas" / "Favorite Locations"
- `favorites.addLocation` - "Adicionar Localização" / "Add Location"
- `favorites.exportCSV` - "Exportar CSV" / "Export CSV"
- `favorites.noFavorites` - "Sem Favoritos" / "No Favorites"

### History (Histórico)
- `history.title` - "Histórico de Pesquisas" / "Search History"
- `history.searchAgain` - "Pesquisar Novamente" / "Search Again"
- `history.clearAll` - "Limpar Tudo" / "Clear All"
- `history.exportCSV` - "Exportar CSV" / "Export CSV"

---

## Exemplo de Atualização de Componente

### Antes (Texto Fixo)
```html
<h1 class="page-title">Painel de Controlo</h1>
<p class="page-subtitle">Visão geral do clima</p>
<button>Pesquisar</button>
```

### Depois (Com Traduções)
```html
<h1 class="page-title">{{ 'dashboard.title' | translate }}</h1>
<p class="page-subtitle">{{ 'dashboard.subtitle' | translate }}</p>
<button>{{ 'common.search' | translate }}</button>
```

---

## Adicionar Novas Traduções

Para adicionar novas traduções, edite o arquivo `language.service.ts`:

```typescript
private pt = {
  // ... traduções existentes
  myNewSection: {
    title: 'Meu Título',
    description: 'Minha Descrição'
  }
};

private en = {
  // ... traduções existentes
  myNewSection: {
    title: 'My Title',
    description: 'My Description'
  }
};
```

Uso no template:
```html
<h1>{{ 'myNewSection.title' | translate }}</h1>
<p>{{ 'myNewSection.description' | translate }}</p>
```

---

## Funcionalidades

✅ **Alternância Dinâmica**: Clique no botão PT/EN no topbar
✅ **Persistência**: Idioma salvo no localStorage
✅ **Reatividade**: Todos os componentes atualizam automaticamente
✅ **Idioma Padrão**: Português (PT)
✅ **Pipe Puro**: Atualiza automaticamente quando o idioma muda
✅ **Navegação Traduzida**: Sidebar já está traduzida

---

## Próximos Passos

Para completar a tradução do sistema:

1. **Dashboard**: Substituir textos fixos por `{{ 'chave' | translate }}`
2. **Weather**: Substituir textos fixos por traduções
3. **Favorites**: Substituir textos fixos por traduções
4. **History**: Substituir textos fixos por traduções
5. **Auth (Login/Register)**: Adicionar traduções

Todos os textos já estão definidos no `LanguageService`, basta usar o pipe `translate` nos templates!
