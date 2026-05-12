import React, { useEffect, useMemo, useState } from 'react';

const emptyForms = {
    user: { UserName: '', Password: '' },
    package: { Package_name: '', fee_charged: '' },
    vehicle: {
        license_plate: '',
        vehicle_type: '',
        vehicle_size: 'small',
        owner_name: '',
        owner_phone: '',
        package_id: '',
    },
    payment: {
        vehicle_id: '',
        package_id: '',
        payment_date: new Date().toISOString().slice(0, 10),
    },
};

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function money(value) {
    return new Intl.NumberFormat('en-US').format(Number(value || 0));
}

export default function WashingBayDashboard() {
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [message, setMessage] = useState('');
    const [forms, setForms] = useState(emptyForms);

    const summaryCards = useMemo(() => {
        if (!data) {
            return [];
        }

        return [
            { label: 'Users', value: data.summary.users_count },
            { label: 'Packages', value: data.summary.packages_count },
            { label: 'Vehicles', value: data.summary.vehicles_count },
            { label: 'Weekly Revenue', value: `${money(data.summary.week_total)} RWF` },
        ];
    }, [data]);

    const loadDashboard = async () => {
        setLoading(true);
        try {
            const response = await fetch('/dashboard/data', {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const payload = await response.json();
            setData(payload);
        } catch (error) {
            setMessage('Could not load dashboard data.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadDashboard();
    }, []);

    const updateForm = (key, field, value) => {
        setForms((current) => ({
            ...current,
            [key]: {
                ...current[key],
                [field]: value,
            },
        }));
    };

    const submitJson = async (url, payload) => {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify(payload),
        });

        if (!response.ok) {
            const error = await response.json().catch(() => ({}));
            throw new Error(error.message || 'Request failed');
        }

        return response.json();
    };

    const handleSubmit = (key, url, payloadBuilder) => async (event) => {
        event.preventDefault();
        setMessage('');

        try {
            await submitJson(url, payloadBuilder(forms[key]));
            setForms((current) => ({ ...current, [key]: emptyForms[key] }));
            await loadDashboard();
            setMessage('Saved successfully.');
        } catch (error) {
            setMessage(error.message);
        }
    };

    const deleteRecord = async (url) => {
        try {
            const response = await fetch(url, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
            });

            if (!response.ok) {
                throw new Error('Delete failed');
            }

            await loadDashboard();
            setMessage('Record deleted.');
        } catch (error) {
            setMessage(error.message);
        }
    };

    const selectedVehicle = data?.vehicles?.find((vehicle) => String(vehicle.Vehicle_id) === String(forms.payment.vehicle_id));

    return (
        <div className="mx-auto max-w-7xl p-6 text-slate-900">
            <div className="glass-panel rounded-3xl p-6">
                <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p className="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-600">Washing Bay React UI</p>
                        <h1 className="text-3xl font-bold">Reception dashboard</h1>
                    </div>
                    <button
                        onClick={loadDashboard}
                        className="rounded-2xl bg-slate-900 px-4 py-3 font-semibold text-white"
                    >
                        Refresh Data
                    </button>
                </div>

                {message ? (
                    <div className="mt-4 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm">
                        {message}
                    </div>
                ) : null}

                {loading ? (
                    <p className="mt-4 text-sm text-slate-500">Loading dashboard...</p>
                ) : null}

                {data ? (
                    <div className="mt-6 space-y-6">
                        <section className="grid gap-4 md:grid-cols-4">
                            {summaryCards.map((card) => (
                                <div key={card.label} className="rounded-3xl bg-white p-5 shadow-sm">
                                    <p className="text-sm text-slate-500">{card.label}</p>
                                    <p className="mt-2 text-2xl font-bold">{card.value}</p>
                                </div>
                            ))}
                        </section>

                        <section className="grid gap-6 lg:grid-cols-2">
                            <form onSubmit={handleSubmit('user', '/users', (payload) => payload)} className="rounded-3xl bg-white p-6 shadow-sm">
                                <h2 className="text-xl font-bold">Create User</h2>
                                <div className="mt-4 grid gap-4">
                                    <input
                                        className="rounded-2xl border border-slate-200 px-4 py-3"
                                        placeholder="User name"
                                        value={forms.user.UserName}
                                        onChange={(event) => updateForm('user', 'UserName', event.target.value)}
                                    />
                                    <input
                                        type="password"
                                        className="rounded-2xl border border-slate-200 px-4 py-3"
                                        placeholder="Password"
                                        value={forms.user.Password}
                                        onChange={(event) => updateForm('user', 'Password', event.target.value)}
                                    />
                                    <button className="rounded-2xl bg-slate-900 px-4 py-3 font-semibold text-white">Save User</button>
                                </div>
                            </form>

                            <form
                                onSubmit={handleSubmit('package', '/packages', (payload) => ({
                                    Package_name: payload.Package_name,
                                    fee_charged: Number(payload.fee_charged),
                                }))}
                                className="rounded-3xl bg-white p-6 shadow-sm"
                            >
                                <h2 className="text-xl font-bold">Create Package</h2>
                                <div className="mt-4 grid gap-4">
                                    <input
                                        className="rounded-2xl border border-slate-200 px-4 py-3"
                                        placeholder="Package name"
                                        value={forms.package.Package_name}
                                        onChange={(event) => updateForm('package', 'Package_name', event.target.value)}
                                    />
                                    <input
                                        type="number"
                                        className="rounded-2xl border border-slate-200 px-4 py-3"
                                        placeholder="Fee charged"
                                        value={forms.package.fee_charged}
                                        onChange={(event) => updateForm('package', 'fee_charged', event.target.value)}
                                    />
                                    <button className="rounded-2xl bg-emerald-600 px-4 py-3 font-semibold text-white">Save Package</button>
                                </div>
                            </form>
                        </section>

                        <section className="grid gap-6 lg:grid-cols-2">
                            <form
                                onSubmit={handleSubmit('vehicle', '/vehicles', (payload) => payload)}
                                className="rounded-3xl bg-white p-6 shadow-sm"
                            >
                                <h2 className="text-xl font-bold">Record Vehicle</h2>
                                <div className="mt-4 grid gap-4">
                                    <input className="rounded-2xl border border-slate-200 px-4 py-3" placeholder="License plate" value={forms.vehicle.license_plate} onChange={(event) => updateForm('vehicle', 'license_plate', event.target.value)} />
                                    <input className="rounded-2xl border border-slate-200 px-4 py-3" placeholder="Vehicle type" value={forms.vehicle.vehicle_type} onChange={(event) => updateForm('vehicle', 'vehicle_type', event.target.value)} />
                                    <select className="rounded-2xl border border-slate-200 px-4 py-3" value={forms.vehicle.vehicle_size} onChange={(event) => updateForm('vehicle', 'vehicle_size', event.target.value)}>
                                        <option value="small">Small</option>
                                        <option value="medium">Medium</option>
                                        <option value="big">Big</option>
                                        <option value="long">Long</option>
                                    </select>
                                    <input className="rounded-2xl border border-slate-200 px-4 py-3" placeholder="Owner name" value={forms.vehicle.owner_name} onChange={(event) => updateForm('vehicle', 'owner_name', event.target.value)} />
                                    <input className="rounded-2xl border border-slate-200 px-4 py-3" placeholder="Owner phone" value={forms.vehicle.owner_phone} onChange={(event) => updateForm('vehicle', 'owner_phone', event.target.value)} />
                                    <select className="rounded-2xl border border-slate-200 px-4 py-3" value={forms.vehicle.package_id} onChange={(event) => updateForm('vehicle', 'package_id', event.target.value)}>
                                        <option value="">Choose package</option>
                                        {data.packages.map((pkg) => (
                                            <option key={pkg.Package_id} value={pkg.Package_id}>
                                                {pkg.Package_name}
                                            </option>
                                        ))}
                                    </select>
                                    <button className="rounded-2xl bg-indigo-600 px-4 py-3 font-semibold text-white">Save Vehicle</button>
                                </div>
                            </form>

                            <form
                                onSubmit={handleSubmit('payment', '/payments', (payload) => payload)}
                                className="rounded-3xl bg-white p-6 shadow-sm"
                            >
                                <h2 className="text-xl font-bold">Record Payment</h2>
                                <div className="mt-4 grid gap-4">
                                    <select className="rounded-2xl border border-slate-200 px-4 py-3" value={forms.payment.vehicle_id} onChange={(event) => updateForm('payment', 'vehicle_id', event.target.value)}>
                                        <option value="">Choose vehicle</option>
                                        {data.vehicles.map((vehicle) => (
                                            <option key={vehicle.Vehicle_id} value={vehicle.Vehicle_id}>
                                                {vehicle.license_plate} - {vehicle.vehicle_size}
                                            </option>
                                        ))}
                                    </select>
                                    <select className="rounded-2xl border border-slate-200 px-4 py-3" value={forms.payment.package_id} onChange={(event) => updateForm('payment', 'package_id', event.target.value)}>
                                        <option value="">Choose package</option>
                                        {data.packages.map((pkg) => (
                                            <option key={pkg.Package_id} value={pkg.Package_id}>
                                                {pkg.Package_name}
                                            </option>
                                        ))}
                                    </select>
                                    <input
                                        type="date"
                                        className="rounded-2xl border border-slate-200 px-4 py-3"
                                        value={forms.payment.payment_date}
                                        onChange={(event) => updateForm('payment', 'payment_date', event.target.value)}
                                    />
                                    <div className="rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                        Amount is calculated on the server.
                                        {selectedVehicle ? (
                                            <span className="mt-1 block">
                                                Selected vehicle size: <strong>{selectedVehicle.vehicle_size}</strong>
                                            </span>
                                        ) : null}
                                    </div>
                                    <button className="rounded-2xl bg-amber-500 px-4 py-3 font-semibold text-white">Save Payment</button>
                                </div>
                            </form>
                        </section>

                        <section className="grid gap-6 lg:grid-cols-2">
                            <div className="rounded-3xl bg-white p-6 shadow-sm">
                                <h2 className="text-xl font-bold">Daily Report</h2>
                                <p className="mt-2 text-sm text-slate-500">
                                    {data.daily_report.date} - {money(data.daily_report.total)} RWF
                                </p>
                                <div className="mt-4 space-y-3">
                                    {data.daily_report.payments.map((payment) => (
                                        <div key={payment.payment_id} className="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3">
                                            <div>
                                                <p className="font-semibold">{payment.license_plate}</p>
                                                <p className="text-sm text-slate-500">{payment.package?.Package_name}</p>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => deleteRecord(`/payments/${payment.payment_id}`)}
                                                className="rounded-full bg-rose-600 px-3 py-2 text-sm text-white"
                                            >
                                                Delete
                                            </button>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            <div className="rounded-3xl bg-white p-6 shadow-sm">
                                <h2 className="text-xl font-bold">Weekly Report</h2>
                                <p className="mt-2 text-sm text-slate-500">
                                    {data.weekly_report.range[0]} to {data.weekly_report.range[1]} - {money(data.weekly_report.total)} RWF
                                </p>
                                <div className="mt-4 space-y-3">
                                    {data.weekly_report.payments.map((payment) => (
                                        <div key={payment.payment_id} className="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3">
                                            <div>
                                                <p className="font-semibold">{payment.license_plate}</p>
                                                <p className="text-sm text-slate-500">{payment.payment_date}</p>
                                            </div>
                                            <span className="font-semibold">{money(payment.amount)} RWF</span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </section>
                    </div>
                ) : null}
            </div>
        </div>
    );
}
