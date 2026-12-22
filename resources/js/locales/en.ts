import type nl from './nl';

const en: typeof nl = {
    common: {
        cancel: 'Cancel',
        save: 'Save',
        email: 'Email address',
        name: 'Name',
        password: 'Password',
        confirmPassword: 'Confirm password',
        showPassword: 'Show password',
        hidePassword: 'Hide password',
    },
    nav: {
        dashboard: 'Dashboard',
        settings: 'Settings',
        logout: 'Log out',
        userMenu: 'Account menu for {name}',
    },
    dashboard: {
        title: 'Dashboard',
        empty: 'Your dashboard is still empty. Add your first widget.',
        edit: 'Edit',
        done: 'Done',
        add: 'Add widget',
        configure: 'Configure {widget}',
        remove: 'Remove {widget}',
    },
    widgets: {
        clock: {
            title: 'Clock',
            showSeconds: 'Show seconds',
        },
        weather: {
            title: 'Weather',
            noLocation: 'Which place do you want the weather for?',
            chooseLocation: 'Choose a place',
            loading: 'Loading weather…',
            failed: 'The weather is unavailable right now. We will try again shortly.',
            details: 'Feels like {feelsLike}, wind {windSpeed} km/h',
            rainChance: '{chance}% rain',
            place: 'Place',
            search: 'Search',
            searchFailed: 'Search is unavailable right now. Try again shortly.',
            noPlaces: 'No places found.',
            conditions: {
                clear: 'Clear',
                partlyCloudy: 'Partly cloudy',
                cloudy: 'Cloudy',
                fog: 'Fog',
                drizzle: 'Drizzle',
                freezingRain: 'Freezing rain',
                rain: 'Rain',
                showers: 'Showers',
                snow: 'Snow',
                thunderstorm: 'Thunderstorm',
                unknown: 'Unknown',
            },
        },
    },
    auth: {
        login: {
            title: 'Log in',
            description: 'Welcome home.',
            remember: 'Stay logged in',
            submit: 'Log in',
            forgot: 'Forgot your password?',
            noAccount: 'No account yet?',
        },
        register: {
            title: 'Create account',
            description: 'Everyone in the house gets their own account.',
            submit: 'Create account',
            hasAccount: 'Already have an account?',
        },
        forgot: {
            title: 'Forgot password',
            description: 'We will email you a link to choose a new one.',
            submit: 'Send reset link',
            back: 'Back to log in',
        },
        reset: {
            title: 'New password',
            description: 'Choose a new password for your account.',
            submit: 'Save password',
        },
        confirm: {
            title: 'Confirm your password',
            description: 'This section has extra protection.',
            submit: 'Confirm',
        },
    },
    settings: {
        title: 'Settings',
        profile: {
            title: 'Profile',
        },
        security: {
            title: 'Password',
            current: 'Current password',
            new: 'New password',
        },
        appearance: {
            title: 'Appearance',
            theme: 'Theme',
            light: 'Light',
            dark: 'Dark',
            system: 'System',
            language: 'Language',
        },
        deleteAccount: {
            title: 'Delete account',
            description:
                'Your account and all related data will be permanently deleted.',
            confirmTitle: 'Permanently delete account?',
            confirmDescription:
                'This cannot be undone. Enter your password to confirm.',
            submit: 'Delete account',
        },
    },
};

export default en;
