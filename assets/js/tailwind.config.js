/* assets/js/tailwind.config.js
   À charger APRÈS le CDN Tailwind.
   Trois couleurs, trois polices, presque pas d'arrondi. */
(function () {
  if (typeof tailwind === 'undefined') return;

  tailwind.config = {
    corePlugins: {
      preflight: false
    },
    theme: {
      extend: {
        colors: {
          paper: '#F1F5F9',
          sheet: '#FFFFFF',
          ink: '#0F172A',
          stamp: '#2563EB'
        },
        fontFamily: {
          display: ['Archivo', 'system-ui', 'sans-serif'],
          mono: ['"IBM Plex Mono"', 'ui-monospace', 'monospace'],
          sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif']
        },
        borderRadius: {
          DEFAULT: '3px',
          sm: '2px',
          md: '3px',
          lg: '4px'
        },
        boxShadow: {
          DEFAULT: '3px 3px 0 #0F172A',
          dur: '4px 4px 0 #0F172A',
          durSm: '3px 3px 0 #0F172A'
        }
      }
    }
  };
})();
