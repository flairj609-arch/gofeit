const dashboardLanguageCodes = { English: 'en', Français: 'fr', Español: 'es', Deutsch: 'de' };

const dashboardContentTranslations = {
    'Vault Protocol': { fr: 'Protocole Vault', es: 'Protocolo Vault', de: 'Vault-Protokoll' },
    'Standard Wealth Platform': { fr: 'Plateforme de gestion de patrimoine', es: 'Plataforma de gestión patrimonial', de: 'Standard-Vermögensplattform' },
    'Special Offers': { fr: 'Offres spéciales', es: 'Ofertas especiales', de: 'Sonderangebote' },
    'Champions League': { fr: 'Ligue des champions', es: 'Liga de Campeones', de: 'Champions League' },
    'Get your tickets to Final !!': { fr: 'Obtenez vos billets pour la finale !', es: '¡Consiga sus entradas para la final!', de: 'Sichern Sie sich Ihre Tickets für das Finale!' },
    'Logout': { fr: 'Déconnexion', es: 'Cerrar sesión', de: 'Abmelden' },
    'Sign Out': { fr: 'Déconnexion', es: 'Cerrar sesión', de: 'Abmelden' },
    'Bank-Grade Security': { fr: 'Sécurité de niveau bancaire', es: 'Seguridad de nivel bancario', de: 'Sicherheit auf Bankniveau' },
    'Fiat Currencies': { fr: 'Devises fiduciaires', es: 'Monedas fiduciarias', de: 'Fiat-Währungen' },
    'Languages': { fr: 'Langues', es: 'Idiomas', de: 'Sprachen' },
    'Loading...': { fr: 'Chargement...', es: 'Cargando...', de: 'Wird geladen...' },
    'Welcome back,': { fr: 'Bon retour,', es: 'Bienvenido de nuevo,', de: 'Willkommen zurück,' },
    'Secured Platform': { fr: 'Plateforme sécurisée', es: 'Plataforma segura', de: 'Gesicherte Plattform' },
    'Your comprehensive financial management platform': { fr: 'Votre plateforme complète de gestion financière', es: 'Su plataforma integral de gestión financiera', de: 'Ihre umfassende Finanzmanagementplattform' },
    'Live Market Data': { fr: 'Données de marché en direct', es: 'Datos de mercado en tiempo real', de: 'Live-Marktdaten' },
    'Real-time Sync': { fr: 'Synchronisation en temps réel', es: 'Sincronización en tiempo real', de: 'Echtzeit-Synchronisierung' },
    'Security Notice': { fr: 'Avis de sécurité', es: 'Aviso de seguridad', de: 'Sicherheitshinweis' },
    'Top Performing Coin': { fr: 'Meilleure cryptomonnaie', es: 'Moneda con mejor rendimiento', de: 'Bestperformende Kryptowährung' },
    '24h best performer': { fr: 'Meilleure performance sur 24 h', es: 'Mejor rendimiento en 24 h', de: 'Bester Wert in 24 Std.' },
    'Bitcoin Dominance': { fr: 'Domination du Bitcoin', es: 'Dominio de Bitcoin', de: 'Bitcoin-Dominanz' },
    'BTC dominance in global market': { fr: 'Domination du BTC sur le marché mondial', es: 'Dominio de BTC en el mercado global', de: 'BTC-Dominanz im globalen Markt' },
    'Total Assets Count': { fr: 'Nombre total d’actifs', es: 'Total de activos', de: 'Gesamtzahl der Vermögenswerte' },
    'Number of different assets': { fr: 'Nombre d’actifs différents', es: 'Número de activos diferentes', de: 'Anzahl verschiedener Vermögenswerte' },
    'Portfolio Analytics': { fr: 'Analyse du portefeuille', es: 'Análisis de cartera', de: 'Portfolioanalyse' },
    'Risk Score': { fr: 'Score de risque', es: 'Puntuación de riesgo', de: 'Risikoscore' },
    'Conservative': { fr: 'Prudent', es: 'Conservador', de: 'Konservativ' },
    'Diversification': { fr: 'Diversification', es: 'Diversificación', de: 'Diversifikation' },
    'Well Balanced': { fr: 'Bien équilibré', es: 'Bien equilibrado', de: 'Gut ausgewogen' },
    'Portfolio Distribution': { fr: 'Répartition du portefeuille', es: 'Distribución de cartera', de: 'Portfolioverteilung' },
    'Security Status': { fr: 'État de sécurité', es: 'Estado de seguridad', de: 'Sicherheitsstatus' },
    'Two-Factor Authentication': { fr: 'Authentification à deux facteurs', es: 'Autenticación de dos factores', de: 'Zwei-Faktor-Authentifizierung' },
    'Active': { fr: 'Active', es: 'Activo', de: 'Aktiv' },
    'KYC Verification': { fr: 'Vérification KYC', es: 'Verificación KYC', de: 'KYC-Verifizierung' },
    'Verified': { fr: 'Vérifié', es: 'Verificado', de: 'Verifiziert' },
    'Financial Insights': { fr: 'Informations financières', es: 'Información financiera', de: 'Finanzielle Einblicke' },
    'Quick Actions': { fr: 'Actions rapides', es: 'Acciones rápidas', de: 'Schnellaktionen' },
    'Withdraw': { fr: 'Retirer', es: 'Retirar', de: 'Auszahlen' },
    'Deposit': { fr: 'Dépôt', es: 'Depósito', de: 'Einzahlen' },
    'Live Markets': { fr: 'Marchés en direct', es: 'Mercados en vivo', de: 'Live-Märkte' },
    'Token Swap': { fr: 'Échange de jetons', es: 'Intercambio de tokens', de: 'Token-Tausch' },
    'Swap Tokens': { fr: 'Échanger des jetons', es: 'Intercambiar tokens', de: 'Token tauschen' },
    'From': { fr: 'De', es: 'Desde', de: 'Von' },
    'To': { fr: 'Vers', es: 'A', de: 'Nach' },
    'Select': { fr: 'Sélectionner', es: 'Seleccionar', de: 'Auswählen' },
    'Rate': { fr: 'Taux', es: 'Tasa', de: 'Kurs' },
    'Fee': { fr: 'Frais', es: 'Comisión', de: 'Gebühr' },
    'Transaction History': { fr: 'Historique des transactions', es: 'Historial de transacciones', de: 'Transaktionsverlauf' },
    'Filter by Coin': { fr: 'Filtrer par cryptomonnaie', es: 'Filtrar por moneda', de: 'Nach Coin filtern' },
    'All Coins': { fr: 'Toutes les cryptomonnaies', es: 'Todas las monedas', de: 'Alle Coins' },
    'Tax Year 2025 Summary': { fr: 'Résumé fiscal 2025', es: 'Resumen fiscal de 2025', de: 'Steuerübersicht 2025' },
    'Total Gains': { fr: 'Gains totaux', es: 'Ganancias totales', de: 'Gesamtgewinne' },
    'Total Losses': { fr: 'Pertes totales', es: 'Pérdidas totales', de: 'Gesamtverluste' },
    'Net Gains': { fr: 'Gains nets', es: 'Ganancias netas', de: 'Nettogewinne' },
    'Est. Tax Liability': { fr: 'Impôt estimé', es: 'Impuesto estimado', de: 'Geschätzte Steuerschuld' },
    'Settings & Profile': { fr: 'Paramètres et profil', es: 'Ajustes y perfil', de: 'Einstellungen und Profil' },
    'Profile Information': { fr: 'Informations du profil', es: 'Información del perfil', de: 'Profilinformationen' },
    'First Name': { fr: 'Prénom', es: 'Nombre', de: 'Vorname' },
    'Last Name': { fr: 'Nom', es: 'Apellido', de: 'Nachname' },
    'Email Address': { fr: 'Adresse e-mail', es: 'Dirección de correo electrónico', de: 'E-Mail-Adresse' },
    'Phone Number': { fr: 'Numéro de téléphone', es: 'Número de teléfono', de: 'Telefonnummer' },
    'Privacy Rights': { fr: 'Droits à la vie privée', es: 'Derechos de privacidad', de: 'Datenschutzrechte' },
    'Wallet Management': { fr: 'Gestion du portefeuille', es: 'Gestión de billetera', de: 'Wallet-Verwaltung' },
    'Secured Wallet': { fr: 'Portefeuille sécurisé', es: 'Billetera segura', de: 'Gesichertes Wallet' },
    'Token Distribution': { fr: 'Répartition des jetons', es: 'Distribución de tokens', de: 'Token-Verteilung' },
    'Coin Name': { fr: 'Nom de la cryptomonnaie', es: 'Nombre de moneda', de: 'Coin-Name' },
    'Withdrawal': { fr: 'Retrait', es: 'Retiro', de: 'Auszahlung' },
    'Security Note:': { fr: 'Note de sécurité :', es: 'Nota de seguridad:', de: 'Sicherheitshinweis:' },
    'Network Warning:': { fr: 'Avertissement réseau :', es: 'Advertencia de red:', de: 'Netzwerkwarnung:' },
    'Live from Wallet': { fr: 'En direct du portefeuille', es: 'En vivo desde la billetera', de: 'Live aus dem Wallet' },
    'USD Value': { fr: 'Valeur en USD', es: 'Valor en USD', de: 'USD-Wert' },
    'Select Tokens': { fr: 'Sélectionner des jetons', es: 'Seleccionar tokens', de: 'Token auswählen' },
    'Available: 0.00': { fr: 'Disponible : 0,00', es: 'Disponible: 0,00', de: 'Verfügbar: 0,00' },
    'Estimated: 0.00': { fr: 'Estimé : 0,00', es: 'Estimado: 0,00', de: 'Geschätzt: 0,00' },
    'Date': { fr: 'Date', es: 'Fecha', de: 'Datum' },
    'Type': { fr: 'Type', es: 'Tipo', de: 'Typ' },
    'Asset': { fr: 'Actif', es: 'Activo', de: 'Vermögenswert' },
    'Amount': { fr: 'Montant', es: 'Cantidad', de: 'Betrag' },
    'Status': { fr: 'Statut', es: 'Estado', de: 'Status' },
    'Loading transactions...': { fr: 'Chargement des transactions...', es: 'Cargando transacciones...', de: 'Transaktionen werden geladen...' },
    'Show all transactions': { fr: 'Afficher toutes les transactions', es: 'Mostrar todas las transacciones', de: 'Alle Transaktionen anzeigen' },
    'Tax Dashboard': { fr: 'Tableau de bord fiscal', es: 'Panel fiscal', de: 'Steuer-Dashboard' },
    'Taxable Events': { fr: 'Événements imposables', es: 'Eventos imponibles', de: 'Steuerpflichtige Ereignisse' },
    'Tax Bracket': { fr: 'Tranche fiscale', es: 'Tramo impositivo', de: 'Steuerklasse' },
    'Forms Generated': { fr: 'Formulaires générés', es: 'Formularios generados', de: 'Erstellte Formulare' },
    'Audit Score': { fr: 'Score d’audit', es: 'Puntuación de auditoría', de: 'Prüfungsbewertung' },
    'Generate Tax Report': { fr: 'Générer le rapport fiscal', es: 'Generar informe fiscal', de: 'Steuerbericht erstellen' },
    'Export Summary': { fr: 'Exporter le résumé', es: 'Exportar resumen', de: 'Zusammenfassung exportieren' },
    'Schedule Review': { fr: 'Planifier une révision', es: 'Programar revisión', de: 'Überprüfung planen' },
    'KYC Documents Submitted': { fr: 'Documents KYC soumis', es: 'Documentos KYC enviados', de: 'KYC-Dokumente eingereicht' },
    'Verification Complete': { fr: 'Vérification terminée', es: 'Verificación completada', de: 'Verifizierung abgeschlossen' },
    'Privacy & Compliance': { fr: 'Confidentialité et conformité', es: 'Privacidad y cumplimiento', de: 'Datenschutz und Compliance' },
    'Data Protection Officer': { fr: 'Délégué à la protection des données', es: 'Responsable de protección de datos', de: 'Datenschutzbeauftragter' },
    'Response Timeframe': { fr: 'Délai de réponse', es: 'Plazo de respuesta', de: 'Antwortfrist' },
    'Manage your crypto wallets, view balances, and execute transactions across multiple currencies.': { fr: 'Gérez vos portefeuilles crypto, consultez les soldes et effectuez des transactions dans plusieurs devises.', es: 'Gestione sus billeteras cripto, consulte saldos y realice transacciones en varias monedas.', de: 'Verwalten Sie Ihre Krypto-Wallets, sehen Sie Guthaben ein und führen Sie Transaktionen in mehreren Währungen aus.' },
    'Copy the wallet address below to deposit funds. Share only with trusted sources.': { fr: 'Copiez l’adresse du portefeuille ci-dessous pour déposer des fonds. Partagez-la uniquement avec des sources de confiance.', es: 'Copie la dirección de billetera a continuación para depositar fondos. Compártala solo con fuentes de confianza.', de: 'Kopieren Sie die untenstehende Wallet-Adresse, um Geld einzuzahlen. Teilen Sie sie nur mit vertrauenswürdigen Quellen.' },
    'Fast, safe, and reliable crypto withdrawals.': { fr: 'Retraits crypto rapides, sûrs et fiables.', es: 'Retiros de criptomonedas rápidos, seguros y confiables.', de: 'Schnelle, sichere und zuverlässige Krypto-Auszahlungen.' },
    'Exchange cryptocurrencies instantly with competitive rates and low fees.': { fr: 'Échangez instantanément des cryptomonnaies à des taux compétitifs et avec de faibles frais.', es: 'Intercambie criptomonedas al instante con tasas competitivas y comisiones bajas.', de: 'Tauschen Sie Kryptowährungen sofort zu wettbewerbsfähigen Kursen und niedrigen Gebühren.' },
    'Synced with Wallet': { fr: 'Synchronisé avec le portefeuille', es: 'Sincronizado con la billetera', de: 'Mit Wallet synchronisiert' },
    'No assets found.': { fr: 'Aucun actif trouvé.', es: 'No se encontraron activos.', de: 'Keine Vermögenswerte gefunden.' },
    'Insufficient Balance': { fr: 'Solde insuffisant', es: 'Saldo insuficiente', de: 'Unzureichendes Guthaben' },
    'Select Different Tokens': { fr: 'Sélectionnez des jetons différents', es: 'Seleccione tokens diferentes', de: 'Verschiedene Token auswählen' },
    'Cannot swap to the same asset': { fr: 'Impossible d’échanger vers le même actif', es: 'No se puede intercambiar por el mismo activo', de: 'Tausch in denselben Vermögenswert nicht möglich' },
    'Transaction History': { fr: 'Historique des transactions', es: 'Historial de transacciones', de: 'Transaktionsverlauf' },
    'Track and analyze all your cryptocurrency transactions.': { fr: 'Suivez et analysez toutes vos transactions en cryptomonnaies.', es: 'Realice un seguimiento y analice todas sus transacciones de criptomonedas.', de: 'Verfolgen und analysieren Sie alle Ihre Kryptowährungstransaktionen.' },
    'Live Data Sync': { fr: 'Synchronisation des données en direct', es: 'Sincronización de datos en vivo', de: 'Live-Datensynchronisierung' },
    'Real-time Updates': { fr: 'Mises à jour en temps réel', es: 'Actualizaciones en tiempo real', de: 'Echtzeit-Updates' },
    'Deposit': { fr: 'Dépôt', es: 'Depósito', de: 'Einzahlung' },
    'Withdrawal': { fr: 'Retrait', es: 'Retiro', de: 'Auszahlung' },
    'Swap': { fr: 'Échange', es: 'Intercambio', de: 'Tausch' },
    'Pending': { fr: 'En attente', es: 'Pendiente', de: 'Ausstehend' },
    'Completed': { fr: 'Terminé', es: 'Completado', de: 'Abgeschlossen' },
    'Failed': { fr: 'Échoué', es: 'Fallido', de: 'Fehlgeschlagen' },
    'Comprehensive cryptocurrency tax reporting and compliance tools for accurate filing.': { fr: 'Outils complets de déclaration fiscale et de conformité crypto pour des déclarations précises.', es: 'Herramientas completas de informes fiscales y cumplimiento de criptomonedas para declaraciones precisas.', de: 'Umfassende Krypto-Steuerberichts- und Compliance-Tools für präzise Erklärungen.' },
    'Current year summary with realized gains/losses': { fr: 'Résumé de l’année en cours avec gains et pertes réalisés', es: 'Resumen del año actual con ganancias y pérdidas realizadas', de: 'Zusammenfassung des aktuellen Jahres mit realisierten Gewinnen und Verlusten' },
    'Settings & Profile': { fr: 'Paramètres et profil', es: 'Ajustes y perfil', de: 'Einstellungen und Profil' },
    'Manage your account settings and preferences.': { fr: 'Gérez les paramètres et préférences de votre compte.', es: 'Administre la configuración y preferencias de su cuenta.', de: 'Verwalten Sie Ihre Kontoeinstellungen und Präferenzen.' },
    'Verified Account': { fr: 'Compte vérifié', es: 'Cuenta verificada', de: 'Verifiziertes Konto' },
    'Your verification documents are complete': { fr: 'Vos documents de vérification sont complets', es: 'Sus documentos de verificación están completos', de: 'Ihre Verifizierungsdokumente sind vollständig' },
    'All required KYC documents have been submitted and verified successfully. Your account has full access to all platform features.': { fr: 'Tous les documents KYC requis ont été soumis et vérifiés avec succès. Votre compte dispose d’un accès complet à toutes les fonctionnalités.', es: 'Todos los documentos KYC requeridos se han enviado y verificado correctamente. Su cuenta tiene acceso completo a todas las funciones.', de: 'Alle erforderlichen KYC-Dokumente wurden erfolgreich eingereicht und verifiziert. Ihr Konto hat vollen Zugriff auf alle Plattformfunktionen.' },
    'Your data protection rights under GDPR': { fr: 'Vos droits à la protection des données au titre du RGPD', es: 'Sus derechos de protección de datos según el RGPD', de: 'Ihre Datenschutzrechte gemäß DSGVO' },
    'Use the displayed deposit address to deposit funds. Copy the address carefully and share it only with trusted sources. Avoid sharing publicly.': { fr: 'Utilisez l’adresse de dépôt affichée pour déposer des fonds. Copiez-la soigneusement et partagez-la uniquement avec des sources de confiance. Évitez tout partage public.', es: 'Utilice la dirección de depósito mostrada para depositar fondos. Cópiela cuidadosamente y compártala solo con fuentes de confianza. Evite compartirla públicamente.', de: 'Verwenden Sie die angezeigte Einzahlungsadresse. Kopieren Sie sie sorgfältig und teilen Sie sie nur mit vertrauenswürdigen Quellen. Vermeiden Sie öffentliche Weitergabe.' },
    'Always select the correct blockchain network when depositing. Sending assets to the wrong network may result in permanent loss. USDT uses TRC20 network for optimal performance and lower fees.': { fr: 'Sélectionnez toujours le bon réseau blockchain lors d’un dépôt. L’envoi vers un mauvais réseau peut entraîner une perte définitive. USDT utilise le réseau TRC20 pour de meilleures performances et des frais réduits.', es: 'Seleccione siempre la red blockchain correcta al depositar. Enviar activos a la red equivocada puede causar una pérdida permanente. USDT utiliza la red TRC20 para un rendimiento óptimo y comisiones más bajas.', de: 'Wählen Sie bei Einzahlungen immer das richtige Blockchain-Netzwerk. Das Senden an ein falsches Netzwerk kann zu dauerhaftem Verlust führen. USDT verwendet TRC20 für optimale Leistung und niedrigere Gebühren.' },
    'Use Send to open the withdrawal form. Verify address and details before confirming.': { fr: 'Utilisez Envoyer pour ouvrir le formulaire de retrait. Vérifiez l’adresse et les détails avant de confirmer.', es: 'Use Enviar para abrir el formulario de retiro. Verifique la dirección y los detalles antes de confirmar.', de: 'Verwenden Sie Senden, um das Auszahlungsformular zu öffnen. Prüfen Sie Adresse und Angaben vor der Bestätigung.' },
    'Always select the correct blockchain network when depositing. Sending assets to the wrong network may result in permanent loss.': { fr: 'Sélectionnez toujours le bon réseau blockchain lors d’un dépôt. L’envoi vers un mauvais réseau peut entraîner une perte définitive.', es: 'Seleccione siempre la red blockchain correcta al depositar. Enviar activos a la red equivocada puede causar una pérdida permanente.', de: 'Wählen Sie bei Einzahlungen immer das richtige Blockchain-Netzwerk. Das Senden an ein falsches Netzwerk kann zu dauerhaftigem Verlust führen.' },
    'Withdrawal request submitted.': { fr: 'Demande de retrait soumise.', es: 'Solicitud de retiro enviada.', de: 'Auszahlungsanfrage eingereicht.' },
    'Your identity has been successfully verified through advanced facial recognition technology. This verification adds an extra layer of security to your account.': { fr: 'Votre identité a été vérifiée avec succès grâce à une technologie avancée de reconnaissance faciale. Cette vérification ajoute une couche de sécurité supplémentaire à votre compte.', es: 'Su identidad se ha verificado correctamente mediante tecnología avanzada de reconocimiento facial. Esta verificación agrega una capa adicional de seguridad a su cuenta.', de: 'Ihre Identität wurde erfolgreich durch fortschrittliche Gesichtserkennung verifiziert. Diese Verifizierung fügt Ihrem Konto eine zusätzliche Sicherheitsebene hinzu.' },
    'Your verification photo is used solely for identity verification and is automatically deleted after successful verification. We comply with GDPR and other privacy regulations to ensure your data is protected at all times.': { fr: 'Votre photo de vérification est utilisée uniquement pour confirmer votre identité et est automatiquement supprimée après vérification. Nous respectons le RGPD et les autres réglementations afin de protéger vos données.', es: 'Su foto de verificación se utiliza únicamente para verificar su identidad y se elimina automáticamente tras una verificación satisfactoria. Cumplimos con el RGPD y otras normas de privacidad.', de: 'Ihr Verifizierungsfoto wird ausschließlich zur Identitätsprüfung verwendet und nach erfolgreicher Prüfung automatisch gelöscht. Wir erfüllen DSGVO und weitere Datenschutzvorschriften.' },
    'GDPR Compliant': { fr: 'Conforme au RGPD', es: 'Cumple con el RGPD', de: 'DSGVO-konform' },
    'Encrypted Storage': { fr: 'Stockage chiffré', es: 'Almacenamiento cifrado', de: 'Verschlüsselte Speicherung' },
    'Auto Deletion': { fr: 'Suppression automatique', es: 'Eliminación automática', de: 'Automatische Löschung' },
    'Privacy First': { fr: 'Confidentialité d’abord', es: 'Privacidad primero', de: 'Datenschutz zuerst' },
    'Tax Event Distribution': { fr: 'Répartition des événements fiscaux', es: 'Distribución de eventos fiscales', de: 'Verteilung der Steuerereignisse' },
    'Monthly Tax Events': { fr: 'Événements fiscaux mensuels', es: 'Eventos fiscales mensuales', de: 'Monatliche Steuerereignisse' },
    'Events': { fr: 'Événements', es: 'Eventos', de: 'Ereignisse' },
    'Trading': { fr: 'Trading', es: 'Comercio', de: 'Handel' },
    'Staking': { fr: 'Staking', es: 'Staking', de: 'Staking' },
    'Mining': { fr: 'Minage', es: 'Minería', de: 'Mining' },
    'Airdrops': { fr: 'Airdrops', es: 'Airdrops', de: 'Airdrops' },
    'Gifts': { fr: 'Cadeaux', es: 'Regalos', de: 'Geschenke' }
};

const originalDashboardText = new WeakMap();

function translateDashboardContent() {
    const language = dashboardLanguageCodes[localStorage.getItem('vas_language')] || 'en';

    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
        acceptNode(node) {
            const parent = node.parentElement;
            if (!parent || ['SCRIPT', 'STYLE', 'OPTION'].includes(parent.tagName)) return NodeFilter.FILTER_REJECT;
            return NodeFilter.FILTER_ACCEPT;
        }
    });

    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    nodes.forEach((node) => {
        const source = originalDashboardText.get(node) || node.nodeValue.trim();
        if (!originalDashboardText.has(node)) originalDashboardText.set(node, source);
        const translated = dashboardContentTranslations[source]?.[language];
        if (translated) node.nodeValue = node.nodeValue.replace(node.nodeValue.trim(), translated);
        else if (language === 'en' && source) node.nodeValue = node.nodeValue.replace(node.nodeValue.trim(), source);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    translateDashboardContent();
    const observer = new MutationObserver((mutations) => {
        if (mutations.some(mutation => mutation.type === 'childList' && mutation.addedNodes.length)) {
            translateDashboardContent();
        }
    });
    observer.observe(document.body, { childList: true, subtree: true });
    document.addEventListener('click', (event) => {
        if (event.target.closest('.language-option')) setTimeout(translateDashboardContent, 0);
    });
});

export { translateDashboardContent };
