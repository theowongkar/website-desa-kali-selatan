import Alpine from 'alpinejs'
import ajaxFilter from './ajax-filter';

window.Alpine = Alpine

Alpine.data('ajaxFilter', ajaxFilter);

Alpine.start()
