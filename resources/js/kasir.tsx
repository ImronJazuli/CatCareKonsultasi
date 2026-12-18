import React from 'react';
import { createRoot } from 'react-dom/client';
import CorbelKasirDashboard, { type KasirBootstrapData } from './components/CorbelKasirDashboard';

const mountNode = document.getElementById('corbel-kasir-root');
const dataNode = document.getElementById('corbel-kasir-data');

if (mountNode && dataNode?.textContent) {
    const initialData = JSON.parse(dataNode.textContent) as KasirBootstrapData;
    createRoot(mountNode).render(
        <React.StrictMode>
            <CorbelKasirDashboard initialData={initialData} />
        </React.StrictMode>,
    );
}
