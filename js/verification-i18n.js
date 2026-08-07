const languages = {
    en: {
        title: 'Verify your identity',
        intro: 'Complete the steps below to verify your identity and secure your account. This helps us protect your assets and comply with regulatory requirements.',
        securePortal: 'Secure identity verification portal',
        formTitle: 'Identity Verification',
        formIntro: 'Fill in your details to complete verification.',
        personal: 'Personal Information',
        firstName: 'First name',
        lastName: 'Last name',
        email: 'Email address',
        phone: 'Phone number',
        taxId: 'Tax ID (optional)',
        document: 'Document Information',
        selectDocument: 'Select document type',
        passport: 'Passport',
        nationalId: 'National ID Card',
        driversLicense: "Driver's License",
        documentPhoto: 'Upload document photo',
        selfiePhoto: 'Upload selfie photo',
        disclaimer: 'We need your passport and selfie to verify your identity. This data is used solely for this purpose, kept secure, and automatically deleted after verification is complete.',
        verify: 'Verify',
        inProgress: 'Verification in progress',
        countdown: 'This usually takes 1 minute to verify your information.',
        redirect: 'You will be redirected to your dashboard once complete.',
        submitting: 'Submitting...',
        sessionExpired: 'Session expired. Please log in again.',
        submissionError: 'Error submitting verification:'
    },
    fr: {
        title: 'Vérifiez votre identité',
        intro: 'Suivez les étapes ci-dessous pour vérifier votre identité et sécuriser votre compte. Cela nous aide à protéger vos actifs et à respecter les exigences réglementaires.',
        securePortal: "Portail sécurisé de vérification d'identité",
        formTitle: "Vérification d'identité",
        formIntro: 'Renseignez vos informations pour finaliser la vérification.',
        personal: 'Informations personnelles',
        firstName: 'Prénom',
        lastName: 'Nom',
        email: 'Adresse e-mail',
        phone: 'Numéro de téléphone',
        taxId: 'Identifiant fiscal (facultatif)',
        document: 'Informations sur le document',
        selectDocument: 'Sélectionnez le type de document',
        passport: 'Passeport',
        nationalId: "Carte nationale d'identité",
        driversLicense: 'Permis de conduire',
        documentPhoto: 'Télécharger la photo du document',
        selfiePhoto: 'Télécharger une photo selfie',
        disclaimer: "Nous avons besoin de votre passeport et de votre selfie pour vérifier votre identité. Ces données sont utilisées uniquement à cette fin, conservées en sécurité et supprimées automatiquement une fois la vérification terminée.",
        verify: 'Vérifier',
        inProgress: 'Vérification en cours',
        countdown: 'La vérification de vos informations prend généralement 1 minute.',
        redirect: 'Vous serez redirigé vers votre tableau de bord une fois la vérification terminée.',
        submitting: 'Envoi en cours...',
        sessionExpired: 'Session expirée. Veuillez vous reconnecter.',
        submissionError: 'Erreur lors de l’envoi de la vérification :'
    },
    es: {
        title: 'Verifique su identidad',
        intro: 'Complete los pasos siguientes para verificar su identidad y proteger su cuenta. Esto nos ayuda a proteger sus activos y cumplir con los requisitos regulatorios.',
        securePortal: 'Portal seguro de verificación de identidad',
        formTitle: 'Verificación de identidad',
        formIntro: 'Complete sus datos para finalizar la verificación.',
        personal: 'Información personal',
        firstName: 'Nombre',
        lastName: 'Apellido',
        email: 'Dirección de correo electrónico',
        phone: 'Número de teléfono',
        taxId: 'Identificación fiscal (opcional)',
        document: 'Información del documento',
        selectDocument: 'Seleccione el tipo de documento',
        passport: 'Pasaporte',
        nationalId: 'Documento nacional de identidad',
        driversLicense: 'Licencia de conducir',
        documentPhoto: 'Cargar foto del documento',
        selfiePhoto: 'Cargar foto selfie',
        disclaimer: 'Necesitamos su pasaporte y selfie para verificar su identidad. Estos datos se utilizan únicamente para este fin, se mantienen seguros y se eliminan automáticamente una vez completada la verificación.',
        verify: 'Verificar',
        inProgress: 'Verificación en curso',
        countdown: 'La verificación de su información suele tardar 1 minuto.',
        redirect: 'Será redirigido a su panel una vez completada la verificación.',
        submitting: 'Enviando...',
        sessionExpired: 'La sesión ha expirado. Inicie sesión de nuevo.',
        submissionError: 'Error al enviar la verificación:'
    },
    de: {
        title: 'Bestätigen Sie Ihre Identität',
        intro: 'Führen Sie die folgenden Schritte aus, um Ihre Identität zu bestätigen und Ihr Konto zu schützen. Dies hilft uns, Ihre Vermögenswerte zu schützen und regulatorische Anforderungen zu erfüllen.',
        securePortal: 'Sicheres Identitätsprüfungsportal',
        formTitle: 'Identitätsprüfung',
        formIntro: 'Geben Sie Ihre Daten ein, um die Prüfung abzuschließen.',
        personal: 'Persönliche Informationen',
        firstName: 'Vorname',
        lastName: 'Nachname',
        email: 'E-Mail-Adresse',
        phone: 'Telefonnummer',
        taxId: 'Steuer-ID (optional)',
        document: 'Dokumentinformationen',
        selectDocument: 'Dokumenttyp auswählen',
        passport: 'Reisepass',
        nationalId: 'Personalausweis',
        driversLicense: 'Führerschein',
        documentPhoto: 'Dokumentfoto hochladen',
        selfiePhoto: 'Selfie-Foto hochladen',
        disclaimer: 'Wir benötigen Ihren Reisepass und Ihr Selfie, um Ihre Identität zu bestätigen. Diese Daten werden ausschließlich zu diesem Zweck verwendet, sicher aufbewahrt und nach Abschluss der Überprüfung automatisch gelöscht.',
        verify: 'Bestätigen',
        inProgress: 'Überprüfung läuft',
        countdown: 'Die Überprüfung Ihrer Informationen dauert normalerweise 1 Minute.',
        redirect: 'Sie werden nach Abschluss der Überprüfung zu Ihrem Dashboard weitergeleitet.',
        submitting: 'Wird gesendet...',
        sessionExpired: 'Sitzung abgelaufen. Bitte melden Sie sich erneut an.',
        submissionError: 'Fehler beim Senden der Verifizierung:'
    }
};

const dashboardToCode = { English: 'en', Français: 'fr', Español: 'es', Deutsch: 'de' };
const language = localStorage.getItem('vasgroup-lang') || dashboardToCode[localStorage.getItem('vas_language')] || 'en';
const translation = languages[language] || languages.en;
window.verificationTranslation = translation;

document.documentElement.lang = language;
document.querySelectorAll('[data-verification-i18n]').forEach((element) => {
    const key = element.dataset.verificationI18n;
    if (translation[key]) element.textContent = translation[key];
});
document.querySelectorAll('[data-verification-placeholder]').forEach((element) => {
    const key = element.dataset.verificationPlaceholder;
    if (translation[key]) element.placeholder = translation[key];
});
