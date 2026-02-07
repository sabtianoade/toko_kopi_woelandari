import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Kasir App Color Palette
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                    950: '#172554',
                },
                secondary: {
                    50: '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                    950: '#020617',
                },
                success: {
                    50: '#f0fdf4',
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                    950: '#052e16',
                },
                warning: {
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                    950: '#451a03',
                },
                danger: {
                    50: '#fef2f2',
                    100: '#fee2e2',
                    200: '#fecaca',
                    300: '#fca5a5',
                    400: '#f87171',
                    500: '#ef4444',
                    600: '#dc2626',
                    700: '#b91c1c',
                    800: '#991b1b',
                    900: '#7f1d1d',
                    950: '#450a0a',
                },
                info: {
                    50: '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae6fd',
                    300: '#7dd3fc',
                    400: '#38bdf8',
                    500: '#0ea5e9',
                    600: '#0284c7',
                    700: '#0369a1',
                    800: '#075985',
                    900: '#0c4a6e',
                    950: '#082f49',
                },
                accent: {
                    50: '#fdf4ff',
                    100: '#fae8ff',
                    200: '#f5d0fe',
                    300: '#f0abfc',
                    400: '#e879f9',
                    500: '#d946ef',
                    600: '#c026d3',
                    700: '#a21caf',
                    800: '#86198f',
                    900: '#701a75',
                    950: '#4a044e',
                },
            },
            backgroundImage: {
                'gradient-primary': 'linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%)',
                'gradient-secondary': 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)',
                'gradient-success': 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
                'gradient-warning': 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
                'gradient-danger': 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)',
                'gradient-info': 'linear-gradient(135deg, #06b6d4 0%, #0891b2 100%)',
                'gradient-accent': 'linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%)',
                'hero-pattern': 'linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%)',
            },
            boxShadow: {
                'soft': '0 2px 15px rgba(0, 0, 0, 0.08)',
                'medium': '0 4px 20px rgba(0, 0, 0, 0.12)',
                'large': '0 8px 30px rgba(0, 0, 0, 0.15)',
                'xl': '0 20px 40px rgba(0, 0, 0, 0.2)',
                'glow-primary': '0 0 20px rgba(59, 130, 246, 0.3)',
                'glow-success': '0 0 20px rgba(16, 185, 129, 0.3)',
                'glow-warning': '0 0 20px rgba(245, 158, 11, 0.3)',
                'glow-danger': '0 0 20px rgba(239, 68, 68, 0.3)',
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.5s ease-out',
                'slide-down': 'slideDown 0.5s ease-out',
                'bounce-gentle': 'bounceGentle 2s infinite',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'spin-slow': 'spin 3s linear infinite',
                'scale-in': 'scaleIn 0.3s ease-out',
                'float': 'float 3s ease-in-out infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                slideDown: {
                    '0%': { transform: 'translateY(-20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                bounceGentle: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.9)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '112': '28rem',
                '128': '32rem',
            },
            fontSize: {
                '2xs': ['0.625rem', { lineHeight: '0.75rem' }],
                '3xs': ['0.5rem', { lineHeight: '0.625rem' }],
            },
            transitionDuration: {
                '400': '400ms',
            },
            transitionTimingFunction: {
                'bounce-in': 'cubic-bezier(0.68, -0.55, 0.265, 1.55)',
                'bounce-out': 'cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
        },
    },

    plugins: [
        forms,
        // Custom plugin for kasir app utilities
        function({ addUtilities, addComponents, theme }) {
            // Custom utilities
            addUtilities({
                '.text-gradient': {
                    'background': 'linear-gradient(135deg, #3b82f6, #8b5cf6)',
                    '-webkit-background-clip': 'text',
                    '-webkit-text-fill-color': 'transparent',
                    'background-clip': 'text',
                },
                '.bg-gradient-primary': {
                    'background': 'linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%)',
                },
                '.bg-gradient-secondary': {
                    'background': 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)',
                },
                '.shadow-glow': {
                    'box-shadow': '0 0 20px rgba(59, 130, 246, 0.3)',
                },
                '.animate-float': {
                    'animation': 'float 3s ease-in-out infinite',
                },
                '.backdrop-blur-glass': {
                    'backdrop-filter': 'blur(10px)',
                    'background': 'rgba(255, 255, 255, 0.1)',
                },
            });

            // Custom components
            addComponents({
                '.btn-primary': {
                    'background': 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
                    'color': 'white',
                    'padding': '0.5rem 1rem',
                    'border-radius': '0.5rem',
                    'font-weight': '600',
                    'transition': 'all 0.3s ease',
                    'box-shadow': '0 2px 8px rgba(59, 130, 246, 0.3)',
                    '&:hover': {
                        'background': 'linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%)',
                        'transform': 'translateY(-2px)',
                        'box-shadow': '0 4px 12px rgba(59, 130, 246, 0.4)',
                    },
                },
                '.card-modern': {
                    'background': 'linear-gradient(135deg, #ffffff 0%, #f8fafc 100%)',
                    'border-radius': '1rem',
                    'box-shadow': '0 4px 20px rgba(0, 0, 0, 0.08)',
                    'transition': 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)',
                    'border': '1px solid rgba(148, 163, 184, 0.1)',
                    'backdrop-filter': 'blur(10px)',
                    '&:hover': {
                        'transform': 'translateY(-8px) scale(1.02)',
                        'box-shadow': '0 20px 40px rgba(0, 0, 0, 0.15)',
                    },
                },
                '.input-modern': {
                    'width': '100%',
                    'padding': '0.75rem 1rem',
                    'border': '2px solid #e2e8f0',
                    'border-radius': '0.75rem',
                    'font-size': '1rem',
                    'transition': 'all 0.3s ease',
                    'background': 'white',
                    '&:focus': {
                        'outline': 'none',
                        'border-color': '#3b82f6',
                        'box-shadow': '0 0 0 3px rgba(59, 130, 246, 0.1)',
                    },
                },
            });
        },
    ],
};
