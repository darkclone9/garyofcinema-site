/**
 * Print Queue Dashboard — Inline JavaScript
 * Embedded inside the WordPress page "Print Queue" (ID: 2992) via the
 * Custom HTML block in Gutenberg.
 *
 * HOW IT WORKS:
 *   - Uses wp.apiFetch (WordPress's built-in authenticated REST client)
 *     to avoid manual nonce management.
 *   - Loads orders with status "processing" by default.
 *   - Displays them in a styled table with a "Mark Complete" button per order.
 *   - "Mark Complete" PUTs status = "completed" to the WooCommerce REST API.
 *
 * REQUIRES:
 *   - User must be logged into WordPress (wp.apiFetch is only available
 *     to authenticated users on the frontend).
 *   - WooCommerce REST API enabled (it is by default).
 */

window.addEventListener('load', function () {

    // ── Button click handlers ────────────────────────────────────────────────
    document.getElementById('btn-processing').addEventListener('click', function() {
        loadOrders('processing');
    });
    document.getElementById('btn-completed').addEventListener('click', function() {
        loadOrders('completed');
    });

    // ── Load orders by status ────────────────────────────────────────────────
    function loadOrders(status) {
        const tbody = document.getElementById('orders-tbody');
        tbody.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';

        wp.apiFetch({ path: '/wc/v3/orders?status=' + status + '&per_page=50' })
            .then(function(orders) {
                if (!orders.length) {
                    tbody.innerHTML = '<tr><td colspan="5">No orders found.</td></tr>';
                    return;
                }
                tbody.innerHTML = '';
                orders.forEach(function(order) {
                    const items = order.line_items.map(function(i) {
                        return i.name + ' x' + i.quantity;
                    }).join(', ');

                    const row = document.createElement('tr');
                    row.innerHTML =
                        '<td>#' + order.id + '</td>' +
                        '<td>' + (order.billing.first_name || '') + ' ' + (order.billing.last_name || '') + '</td>' +
                        '<td>' + items + '</td>' +
                        '<td>' + order.status + '</td>' +
                        '<td>' + (order.status === 'processing'
                            ? '<button onclick="markComplete(' + order.id + ')">Mark Complete</button>'
                            : '—') + '</td>';
                    tbody.appendChild(row);
                });
            })
            .catch(function(err) {
                tbody.innerHTML = '<tr><td colspan="5">Error loading orders: ' + (err.message || err) + '</td></tr>';
            });
    }

    // ── Mark an order complete ───────────────────────────────────────────────
    window.markComplete = function(orderId) {
        wp.apiFetch({
            path: '/wc/v3/orders/' + orderId,
            method: 'PUT',
            data: { status: 'completed' }
        })
        .then(function() {
            loadOrders('processing');
        })
        .catch(function(err) {
            alert('Error: ' + (err.message || err));
        });
    };

    // ── Initial load ─────────────────────────────────────────────────────────
    loadOrders('processing');
});
