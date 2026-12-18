import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import AdminWorkspace, { type AdminBootstrapData } from './components/AdminWorkspace';

const el = document.getElementById('admin-workspace-root');
const dataEl = document.getElementById('admin-workspace-data');

if (el && dataEl?.textContent) {
    const initialData = JSON.parse(dataEl.textContent) as AdminBootstrapData;
    createRoot(el).render(
        <StrictMode>
            <AdminWorkspace initialData={initialData} />
        </StrictMode>,
    );
}
