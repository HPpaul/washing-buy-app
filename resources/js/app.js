import './bootstrap';
import React from 'react';
import ReactDOM from 'react-dom/client';
import WashingBayDashboard from './components/WashingBayDashboard';

const mountPoint = document.getElementById('react-washing-bay-app');

if (mountPoint) {
    ReactDOM.createRoot(mountPoint).render(
        React.createElement(
            React.StrictMode,
            null,
            React.createElement(WashingBayDashboard),
        ),
    );
}
