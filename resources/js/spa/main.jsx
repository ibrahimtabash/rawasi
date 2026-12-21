import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import Layout from './components/Layout';

const pages = import.meta.glob('./Pages/*.jsx', { eager: true });

createInertiaApp({
    title: (title) => title,
    resolve: (name) => {
        const page = pages[`./Pages/${name}.jsx`];
        if (!page) throw new Error(`Unknown page: ${name}`);
        const component = page.default;
        // One persistent layout keeps the header mounted and drives page transitions.
        component.layout ??= (content) => <Layout>{content}</Layout>;
        return component;
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
    progress: { color: '#c2652a', showSpinner: false },
});
