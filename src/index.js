import { useState, useEffect } from '@wordpress/element';

function App() {

    const { ajax_url, nonce, roles } = OUN_DATA;

    const [users, setUsers] = useState([]);
    const [days, setDays] = useState(180);
    const [role, setRole] = useState('');
    const [order, setOrder] = useState('ASC');
    const [loading, setLoading] = useState(false);

    const fetchUsers = () => {

        setLoading(true);

        const formData = new FormData();
        formData.append('action', 'oun_get_users');
        formData.append('nonce', nonce);
        formData.append('days', days);
        formData.append('role', role);
        formData.append('order', order);

        fetch(ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                setUsers(data.data);
            }
            setLoading(false);
        });
    };

    useEffect(() => {
        fetchUsers();
    }, []);

    return (
        <div>

            <div style={{ marginBottom: '20px' }}>

                <input
                    type="number"
                    value={days}
                    onChange={e => setDays(e.target.value)}
                />

                <select onChange={e => setRole(e.target.value)}>
                    <option value="">All Roles</option>
                    {roles.map(r => (
                        <option key={r.key} value={r.key}>
                            {r.label}
                        </option>
                    ))}
                </select>

                <button onClick={() => setOrder(order === 'ASC' ? 'DESC' : 'ASC')}>
                    Sort
                </button>

                <button onClick={fetchUsers}>
                    Apply
                </button>

            </div>

            {loading && <p>Loading...</p>}

            {!loading && users.map(user => (
                <div key={user.id} style={{
                    border: '1px solid #ddd',
                    padding: '15px',
                    marginBottom: '15px'
                }}>
                    <div><strong>{user.name}</strong></div>
                    <div>{user.email}</div>
                    <div>{user.last_login}</div>
                </div>
            ))}

        </div>
    );
}

export default App;