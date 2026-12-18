import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import DoctorWorkspace, { type DoctorBootstrapData } from './components/DoctorWorkspace';

const el = document.getElementById('doctor-workspace-root');
const dataEl = document.getElementById('doctor-workspace-data');

if (el && dataEl?.textContent) {
    const initialData = JSON.parse(dataEl.textContent) as DoctorBootstrapData;
    createRoot(el).render(
        <StrictMode>
            <DoctorWorkspace initialData={initialData} />
        </StrictMode>,
    );
}
