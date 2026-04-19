import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class', // Activez le mode sombre pour plus d'élégance
    
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                // Police principale pour le texte courant
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
                // Police élégante pour les titres et le logo
                serif: ['Cormorant Garamond', 'Georgia', ...defaultTheme.fontFamily.serif],
                // Police alternative pour l'élégance
                elegant: ['Playfair Display', 'Cormorant Garamond', 'serif'],
            },
            
            colors: {
                // Palette de couleurs "Soin & Élégance"
                'elegance': {
                    50: '#fdf8f5',
                    100: '#fbf0e8',
                    200: '#f7e1d1',
                    300: '#f0c8aa',
                    400: '#e6a87c',
                    500: '#db8a5a',
                    600: '#c96e42',
                    700: '#a85635',
                    800: '#86462c',
                    900: '#6d3b25',
                    950: '#3a1d11',
                },
                'gold': {
                    50: '#fef9e3',
                    100: '#fdf0c4',
                    200: '#fce18a',
                    300: '#fad055',
                    400: '#f8c12e',
                    500: '#e8a80d',
                    600: '#c4820a',
                    700: '#9c5d0b',
                    800: '#814a0e',
                    900: '#6e3c10',
                    950: '#401e05',
                }
            },
            
            animation: {
                'fade-in': 'fadeIn 0.8s ease-out',
                'slide-up': 'slideUp 0.6s ease-out',
                'slide-in-right': 'slideInRight 0.5s ease-out',
                'slide-in-left': 'slideInLeft 0.5s ease-out',
                'float': 'float 3s ease-in-out infinite',
                'pulse-slow': 'pulse 3s infinite',
                'shine': 'shine 2s infinite',
            },
            
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideInRight: {
                    '0%': { opacity: '0', transform: 'translateX(-30px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                slideInLeft: {
                    '0%': { opacity: '0', transform: 'translateX(30px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                shine: {
                    '0%': { backgroundPosition: '200% center' },
                    '100%': { backgroundPosition: '-200% center' },
                }
            },
            
            backgroundSize: {
                '200%': '200%',
            },
            
            letterSpacing: {
                'widest': '0.2em',
                'super-wide': '0.3em',
            },
            
            backdropBlur: {
                xs: '2px',
            },
        },
    },

    plugins: [
        forms, 
        typography,
        // Plugin pour les effets de texte (optionnel)
        function({ addUtilities }) {
            addUtilities({
                '.text-gradient': {
                    background: 'linear-gradient(135deg, #c96e42 0%, #e6a87c 50%, #db8a5a 100%)',
                    backgroundClip: 'text',
                    color: 'transparent',
                },
                '.text-shine': {
                    background: 'linear-gradient(120deg, #e6a87c 0%, #fff 50%, #e6a87c 100%)',
                    backgroundSize: '200% auto',
                    backgroundClip: 'text',
                    color: 'transparent',
                    animation: 'shine 2s linear infinite',
                },
                '.border-glow': {
                    boxShadow: '0 0 20px rgba(219, 138, 90, 0.3)',
                },
            });
        },
    ],
};
// import defaultTheme from 'tailwindcss/defaultTheme';
// import forms from '@tailwindcss/forms';
// import typography from '@tailwindcss/typography';

// /** @type {import('tailwindcss').Config} */
// export default {

//     //darkMode: 'class',
    
//     content: [
//         './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
//         './vendor/laravel/jetstream/**/*.blade.php',
//         './storage/framework/views/*.php',
//         './resources/views/**/*.blade.php',
//     ],

//     theme: {
//         extend: {
//             fontFamily: {
//                 sans: ['Figtree', ...defaultTheme.fontFamily.sans],
//             },
//         },
//     },

//     plugins: [forms, typography],
// };
