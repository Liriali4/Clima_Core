import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable } from 'rxjs';

export type Language = 'pt' | 'en';

@Injectable({
  providedIn: 'root'
})
export class LanguageService {
  private readonly STORAGE_KEY = 'app-language';
  private languageSubject: BehaviorSubject<Language>;
  public language$: Observable<Language>;

  constructor() {
    const savedLanguage = this.getSavedLanguage();
    this.languageSubject = new BehaviorSubject<Language>(savedLanguage);
    this.language$ = this.languageSubject.asObservable();
    this.setDocumentLanguage(savedLanguage);
  }

  private setDocumentLanguage(lang: Language): void {
    document.documentElement.lang = lang;
  }

  private getSavedLanguage(): Language {
    const saved = localStorage.getItem(this.STORAGE_KEY) || localStorage.getItem('language');
    if (saved === 'en' || saved === 'pt') {
      return saved;
    }

    const user = localStorage.getItem('user');
    if (user) {
      try {
        const parsed = JSON.parse(user);
        if (parsed.preferred_language === 'en' || parsed.preferred_language === 'pt') {
          return parsed.preferred_language;
        }
      } catch {
        localStorage.removeItem('user');
      }
    }

    return 'pt';
  }

  getCurrentLanguage(): Language {
    return this.languageSubject.value;
  }

  setLanguage(lang: Language): void {
    localStorage.setItem(this.STORAGE_KEY, lang);
    localStorage.setItem('language', lang);
    this.languageSubject.next(lang);
    this.setDocumentLanguage(lang);
  }

  getAvailableLanguages(): { code: Language; name: string }[] {
    return [
      { code: 'pt', name: 'Português' },
      { code: 'en', name: 'English' }
    ];
  }

  toggleLanguage(): void {
    const newLang: Language = this.getCurrentLanguage() === 'pt' ? 'en' : 'pt';
    this.setLanguage(newLang);
  }

  translate(key: string): string {
    const translations = this.getCurrentLanguage() === 'pt' ? this.pt : this.en;
    return this.getNestedTranslation(translations, key) || key;
  }

  private getNestedTranslation(obj: any, path: string): string {
    return path.split('.').reduce((prev, curr) => prev?.[curr], obj);
  }

  // Traduções em Português
  private pt = {
    common: {
      loading: 'A carregar...',
      error: 'Erro',
      success: 'Sucesso',
      search: 'Pesquisar',
      cancel: 'Cancelar',
      save: 'Guardar',
      delete: 'Eliminar',
      edit: 'Editar',
      add: 'Adicionar',
      close: 'Fechar',
      back: 'Voltar',
      required: 'é obrigatório',
      changeLanguage: 'Mudar idioma',
      toggleTheme: 'Alternar tema'
    },
    nav: {
      dashboard: 'Painel de Controlo',
      weather: 'Previsão',
      favorites: 'Favoritos',
      history: 'Histórico',
      reports: 'Relatórios',
      profile: 'Perfil',
      admin: 'Admin',
      settings: 'Definições',
      logout: 'Sair'
    },
    auth: {
      login: 'Entrar',
      register: 'Registar',
      logout: 'Sair',
      username: 'Nome de Utilizador',
      password: 'Palavra-passe',
      confirmPassword: 'Confirmar Palavra-passe',
      email: 'Email',
      emailPlaceholder: 'Digite o seu email',
      passwordPlaceholder: '••••••••',
      confirmPasswordPlaceholder: 'Confirme a palavra-passe',
      rememberMe: 'Lembrar-me',
      welcomeBack: 'Bem-vindo de Volta',
      loginSubtitle: 'Entre no seu painel meteorológico',
      registerSubtitle: 'Registe-se para aceder ao painel meteorológico',
      createAccount: 'Criar Conta',
      noAccount: 'Não tem uma conta?',
      hasAccount: 'Já tem uma conta?',
      signIn: 'Entrar',
      signUp: 'Criar uma conta',
      backToHome: 'Voltar ao Início',
      loggingIn: 'A entrar...',
      registering: 'A registar...',
      emailRequired: 'Email é obrigatório',
      emailInvalid: 'Digite um email válido',
      passwordRequired: 'Password é obrigatória',
      passwordMinLength: 'A palavra-passe deve ter no mínimo 6 caracteres',
      confirmPasswordRequired: 'Confirmação é obrigatória',
      passwordsMismatch: 'As palavras-passe não coincidem',
      invalidCredentials: 'Email ou palavra-passe inválidos. Tente novamente.',
      registrationFailed: 'Falha no registo. Por favor tente novamente.',
      changePassword: {
        title: 'Alterar Palavra-passe',
        subtitle: 'Atualize a senha da sua conta com segurança.',
        currentPassword: 'Palavra-passe Atual',
        currentPasswordPlaceholder: 'Digite a palavra-passe atual',
        newPassword: 'Nova Palavra-passe',
        newPasswordPlaceholder: 'Digite a nova palavra-passe',
        confirmNewPassword: 'Confirmar Nova Palavra-passe',
        confirmNewPasswordPlaceholder: 'Repita a nova palavra-passe',
        submit: 'Salvar Palavra-passe',
        success: 'Palavra-passe atualizada com sucesso'
      },
      errors: {
        passwordRequired: 'Palavra-passe é obrigatória',
        passwordMinLength: 'Palavra-passe deve ter no mínimo 6 caracteres',
        passwordMismatch: 'Palavras-passe não coincidem'
      }
    },
    dashboard: {
      title: 'Painel de Controlo',
      subtitle: 'Visão geral do clima e atividade recente',
      searchWeather: 'Pesquisar Clima',
      currentWeather: 'Clima Atual',
      feelsLike: 'Sensação Térmica',
      humidity: 'Humidade',
      wind: 'Velocidade do Vento',
      visibility: 'Visibilidade',
      favorites: 'Localizações Favoritas',
      recentSearches: 'Pesquisas Recentes',
      viewAll: 'Ver Tudo',
      viewHistory: 'Ver Histórico',
      noWeatherData: 'Sem Dados Meteorológicos',
      unableToLoad: 'Falha ao carregar o clima para a sua localização',
      loadingData: 'A carregar dados meteorológicos...',
      noFavorites: 'Sem Favoritos',
      noFavoritesDesc: 'Adicione localizações aos favoritos para acesso rápido',
      addFavorite: 'Adicionar Favorito'
    },
    weather: {
      title: 'Previsão Meteorológica',
      subtitle: 'Pesquise o clima de qualquer cidade do mundo',
      search: 'Pesquisar',
      searchPlaceholder: 'Pesquisar cidade... (ex: Lisboa, Porto, Londres)',
      searching: 'A pesquisar...',
      loadingData: 'A carregar dados meteorológicos...',
      errorLoading: 'Falha ao carregar dados meteorológicos. Por favor, tente novamente.',
      tryAgain: 'Tentar Novamente',
      addToFavorites: 'Adicionar aos Favoritos',
      addedToFavorites: 'Adicionado aos favoritos com sucesso!',
      failedToAdd: 'Falha ao adicionar favorito',
      feelsLike: 'Sensação térmica',
      humidity: 'Humidade',
      windSpeed: 'Velocidade do Vento',
      pressure: 'Pressão',
      clouds: 'Nebulosidade',
      visibility: 'Visibilidade',
      sunrise: 'Nascer do Sol',
      sunset: 'Pôr do Sol'
    },
    favorites: {
      title: 'Localizações Favoritas',
      subtitle: 'Gerir as suas localizações guardadas',
      addLocation: 'Adicionar Localização',
      addPlaceholder: 'Nome da cidade...',
      add: 'Adicionar',
      adding: 'A adicionar...',
      loading: 'A carregar favoritos...',
      loadingWeather: 'A carregar...',
      addedDatePrefix: 'Adicionado',
      remove: 'Remover',
      exportCSV: 'Exportar CSV',
      noFavorites: 'Sem Favoritos',
      noFavoritesDesc: 'Adicione cidades aos favoritos para acompanhar o clima',
      suggestions: 'Sugestões: Lisboa, Porto, Londres, Paris, Nova Iorque'
    },
    history: {
      title: 'Histórico de Pesquisas',
      subtitle: 'As suas pesquisas meteorológicas recentes',
      searchAgain: 'Pesquisar Novamente',
      clearAll: 'Limpar Tudo',
      exportCSV: 'Exportar CSV',
      loading: 'A carregar histórico...',
      noHistory: 'Sem Histórico',
      noHistoryDesc: 'As suas pesquisas meteorológicas aparecerão aqui',
      startSearching: 'Comece a pesquisar para ver o histórico',
      searchWeather: 'Pesquisar Clima',
      noHistoryTitle: 'Sem Histórico de Pesquisas',
      emptyHelp: 'As suas pesquisas meteorológicas aparecerão aqui. Comece por pesquisar uma localização.'
    },
    landing: {
      heroBadge: 'Dados em tempo real',
      heroTitle: 'Inteligência meteorológica para melhores decisões',
      heroSubtitle: 'Obtenha dados meteorológicos precisos e em tempo real para qualquer localização no mundo. Tome decisões mais inteligentes com a nossa plataforma profissional.',
      getStarted: 'Começar Grátis',
      learnMore: 'Saber mais',
      signIn: 'Entrar',
      statCities: 'Cidades',
      statAccuracy: 'Precisão',
      statUpdates: 'Atualizações',
      featuresTitle: 'Funcionalidades Poderosas',
      featuresSubtitle: 'Tudo o que precisa para acompanhar o clima de forma completa',
      featureRealTime: 'Dados em Tempo Real',
      featureRealTimeDesc: 'Informações meteorológicas instantâneas e atualizadas de fontes confiáveis',
      featureForecasts: 'Previsões Precisas',
      featureForecastsDesc: 'Previsões de 7 dias com algoritmos meteorológicos avançados',
      featureFavorites: 'Guardar Favoritos',
      featureFavoritesDesc: 'Acesso rápido ao clima das suas localizações mais importantes',
      featureHistory: 'Histórico de Pesquisas',
      featureHistoryDesc: 'Acompanhe as suas pesquisas anteriores e consultas meteorológicas',
      featureCoverage: 'Cobertura Global',
      featureCoverageDesc: 'Acesso a dados meteorológicos de mais de 200.000 cidades em todo o mundo',
      featureInterface: 'Interface Limpa',
      featureInterfaceDesc: 'Design profissional e minimalista para acompanhamento sem distrações',
      ctaTitle: 'Pronto para começar?',
      ctaSubtitle: 'Junte-se a milhares de utilizadores que confiam na nossa plataforma',
      createFreeAccount: 'Criar Conta Gratuita',
      footerDesc: 'Plataforma profissional de previsão meteorológica',
      footerProduct: 'Produto',
      footerFeatures: 'Funcionalidades',
      footerPricing: 'Preços',
      footerAPI: 'API',
      footerCompany: 'Empresa',
      footerAbout: 'Sobre',
      footerContact: 'Contacto',
      footerBlog: 'Blog',
      footerLegal: 'Legal',
      footerPrivacy: 'Privacidade',
      footerTerms: 'Termos',
      footerCookies: 'Cookies',
      footerCopyright: '© 2024 Weather Forecast. Todos os direitos reservados.'
    },
    navbar: {
      brand: 'Weather',
      dashboard: 'Dashboard',
      weather: 'Weather',
      favorites: 'Favorites',
      history: 'History',
      signIn: 'Sign In',
      getStarted: 'Get Started',
      exit: 'Exit'
    }
  };

  // Traduções em Inglês
  private en = {
    common: {
      loading: 'Loading...',
      error: 'Error',
      success: 'Success',
      search: 'Search',
      cancel: 'Cancel',
      save: 'Save',
      delete: 'Delete',
      edit: 'Edit',
      add: 'Add',
      close: 'Close',
      back: 'Back',
      required: 'is required',
      changeLanguage: 'Change Language',
      toggleTheme: 'Toggle Theme'
    },
    nav: {
      dashboard: 'Dashboard',
      weather: 'Weather',
      favorites: 'Favorites',
      history: 'History',
      reports: 'Reports',
      profile: 'Profile',
      admin: 'Admin',
      settings: 'Settings',
      logout: 'Logout'
    },
    auth: {
      login: 'Login',
      register: 'Register',
      logout: 'Logout',
      username: 'Username',
      password: 'Password',
      confirmPassword: 'Confirm Password',
      email: 'Email',
      emailPlaceholder: 'Enter your email',
      passwordPlaceholder: '••••••••',
      confirmPasswordPlaceholder: 'Confirm your password',
      rememberMe: 'Remember me',
      welcomeBack: 'Welcome Back',
      loginSubtitle: 'Sign in to your weather dashboard',
      registerSubtitle: 'Register to access the weather dashboard',
      createAccount: 'Create Account',
      noAccount: "Don't have an account?",
      hasAccount: 'Already have an account?',
      signIn: 'Sign In',
      signUp: 'Sign Up',
      backToHome: 'Back to Home',
      loggingIn: 'Logging in...',
      registering: 'Registering...',
      emailRequired: 'Email is required',
      emailInvalid: 'Please enter a valid email',
      passwordRequired: 'Password is required',
      passwordMinLength: 'Password must be at least 6 characters',
      confirmPasswordRequired: 'Confirmation is required',
      invalidCredentials: 'Invalid email or password. Please try again.',
      registrationFailed: 'Registration failed. Please try again.',
      changePassword: {
        title: 'Change Password',
        subtitle: 'Update your account password securely.',
        currentPassword: 'Current Password',
        currentPasswordPlaceholder: 'Enter current password',
        newPassword: 'New Password',
        newPasswordPlaceholder: 'Enter new password',
        confirmNewPassword: 'Confirm New Password',
        confirmNewPasswordPlaceholder: 'Repeat the new password',
        submit: 'Save Password',
        success: 'Password updated successfully'
      },
      errors: {
        passwordRequired: 'Password is required',
        passwordMinLength: 'Password must be at least 6 characters',
        passwordMismatch: 'Passwords do not match'
      }
    },
    dashboard: {
      title: 'Dashboard',
      subtitle: 'Weather overview and recent activity',
      searchWeather: 'Search Weather',
      currentWeather: 'Current Weather',
      feelsLike: 'Feels Like',
      humidity: 'Humidity',
      wind: 'Wind Speed',
      visibility: 'Visibility',
      favorites: 'Favorite Locations',
      recentSearches: 'Recent Searches',
      viewAll: 'View All',
      viewHistory: 'View history',
      noWeatherData: 'No Weather Data',
      unableToLoad: 'Unable to load weather for your location',
      loadingData: 'Loading weather data...',
      noFavorites: 'No Favorites',
      noFavoritesDesc: 'Add locations to favorites for quick access',
      addFavorite: 'Add Favorite'
    },
    weather: {
      title: 'Weather Forecast',
      subtitle: 'Search weather for any city in the world',
      search: 'Search',
      searchPlaceholder: 'Search city... (e.g., Lisbon, London, New York)',
      searching: 'Searching...',
      loadingData: 'Loading weather data...',
      errorLoading: 'Failed to load weather data. Please try again.',
      tryAgain: 'Try Again',
      addToFavorites: 'Add to Favorites',
      addedToFavorites: 'Successfully added to favorites!',
      failedToAdd: 'Failed to add favorite',
      feelsLike: 'Feels like',
      humidity: 'Humidity',
      windSpeed: 'Wind Speed',
      pressure: 'Pressure',
      clouds: 'Clouds',
      visibility: 'Visibility',
      sunrise: 'Sunrise',
      sunset: 'Sunset'
    },
    favorites: {
      title: 'Favorite Locations',
      subtitle: 'Manage your saved locations',
      addLocation: 'Add Location',
      addPlaceholder: 'City name...',
      add: 'Add',
      adding: 'Adding...',
      loading: 'Loading favorites...',
      loadingWeather: 'Loading...',
      addedDatePrefix: 'Added',
      remove: 'Remove',
      exportCSV: 'Export CSV',
      noFavorites: 'No Favorites',
      noFavoritesDesc: 'Add cities to favorites to track their weather',
      suggestions: 'Suggestions: Lisbon, London, Paris, New York, Tokyo'
    },
    history: {
      title: 'Search History',
      subtitle: 'Your recent weather searches',
      searchAgain: 'Search Again',
      clearAll: 'Clear All',
      exportCSV: 'Export CSV',
      loading: 'Loading history...',
      noHistory: 'No History',
      noHistoryDesc: 'Your weather searches will appear here',
      startSearching: 'Start searching to see history',
      searchWeather: 'Search Weather',
      noHistoryTitle: 'No Search History',
      emptyHelp: 'Your weather searches will appear here. Start searching to see history.'
    },
    landing: {
      heroBadge: 'Real-time data',
      heroTitle: 'Weather intelligence for better decisions',
      heroSubtitle: 'Get real-time, accurate weather data for any location worldwide. Make smarter daily decisions with our professional weather forecasting platform.',
      getStarted: 'Get Started Free',
      learnMore: 'Learn more',
      signIn: 'Sign In',
      statCities: 'Cities',
      statAccuracy: 'Accuracy',
      statUpdates: 'Updates',
      featuresTitle: 'Powerful Features',
      featuresSubtitle: 'Everything you need for comprehensive weather tracking',
      featureRealTime: 'Real-Time Data',
      featureRealTimeDesc: 'Get instant, up-to-date weather information from trusted data sources',
      featureForecasts: 'Accurate Forecasts',
      featureForecastsDesc: '7-day forecasts powered by advanced meteorological algorithms',
      featureFavorites: 'Save Favorites',
      featureFavoritesDesc: 'Quickly access weather for your most important locations',
      featureHistory: 'Search History',
      featureHistoryDesc: 'Keep track of your previous searches and weather queries',
      featureCoverage: 'Global Coverage',
      featureCoverageDesc: 'Access weather data for over 200,000 cities worldwide',
      featureInterface: 'Clean Interface',
      featureInterfaceDesc: 'Professional, minimal design for distraction-free weather tracking',
      ctaTitle: 'Ready to get started?',
      ctaSubtitle: 'Join thousands of users who rely on our platform for weather intelligence',
      createFreeAccount: 'Create Free Account',
      footerDesc: 'Professional weather forecasting platform',
      footerProduct: 'Product',
      footerFeatures: 'Features',
      footerPricing: 'Pricing',
      footerAPI: 'API',
      footerCompany: 'Company',
      footerAbout: 'About',
      footerContact: 'Contact',
      footerBlog: 'Blog',
      footerLegal: 'Legal',
      footerPrivacy: 'Privacy',
      footerTerms: 'Terms',
      footerCookies: 'Cookies',
      footerCopyright: '© 2024 Weather Forecast. All rights reserved.'
    },
    navbar: {
      brand: 'Weather',
      dashboard: 'Dashboard',
      weather: 'Weather',
      favorites: 'Favorites',
      history: 'History',
      signIn: 'Sign In',
      getStarted: 'Get Started',
      exit: 'Exit'
    }
  };
}
