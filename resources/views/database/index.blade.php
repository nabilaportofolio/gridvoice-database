
@extends('layouts.gridvoice')

@section('title', 'Database')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/gridvoice/database.css') }}">

<div class="db-page">

    <div class="db-heading">
        <div>
            <p class="db-eyebrow">Home / Database</p>
            <h1>Database</h1>
        </div>
    </div>

    <section class="db-panel db-filter-panel">
        <h2>Filter by</h2>

        <form id="db-filter-form" class="db-reference-filters">

            <label>
                <span>Platform</span>
                <select id="db-platform">
                    <option value="">All platforms</option>
                    <option>Instagram</option>
                    <option>Youtube</option>
                    <option>TikTok</option>
                </select>
            </label>

            <label>
                <span>Nama</span>
                <input type="text" id="db-name" placeholder="nama">
            </label>

            <label>
                <span>Username</span>
                <input type="text" id="db-username" placeholder="username">
            </label>

            <label>
                <span>Tier</span>
                <select id="db-tier">
                    <option value="">All tiers</option>
                    <option>Nano</option>
                    <option>Micro</option>
                    <option>Macro</option>
                    <option>Mega</option>
                </select>
            </label>

            <label>
                <span>Gender</span>
                <select id="db-gender">
                    <option value="">All genders</option>
                    <option>Laki-laki</option>
                    <option>Perempuan</option>
                </select>
            </label>

            <label>
                <span>Category</span>
                <input type="text" id="db-category" placeholder="category">
            </label>

            <label>
                <span>Location</span>
                <input type="text" id="db-location" placeholder="location">
            </label>

            <div class="db-filter-actions">
                <button type="submit" class="db-search-btn">Search</button>
                <button type="reset" class="db-reset-btn" id="db-reset">Reset</button>
            </div>
        </form>
    </section>

    <section class="db-panel db-directory-panel">
        <div class="db-panel-heading">
            <div>
                <h2>Creator Directory</h2>
                <p>List of creators registered in the database</p>
            </div>
            <span class="db-record-count" id="db-count">4 records</span>
        </div>

        <div class="db-table-wrap">
            <table class="db-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Platform</th>
                        <th>Username</th>
                        <th>Tier</th>
                        <th>Gender</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Created Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="db-table-body">

                    <tr
                        data-name="Marco Botton"
                        data-platform="Instagram"
                        data-username="marcobotton"
                        data-followers="8.500"
                        data-tier="Nano"
                        data-gender="Laki-laki"
                        data-category="Beauty, Makeup"
                        data-location="Jakarta Selatan"
                        data-date="23-03-2025"
                        data-cp="Alex"
                        data-phone="081234567890"
                        data-email="alex@management.com"
                        data-rate-storytap="750000"
                        data-rate-feed="1500000"
                        data-rate-story="500000">

                        <td><strong>Marco Botton</strong></td>
                        <td>Instagram</td>
                        <td>marcobotton</td>
                        <td><span class="db-tier nano">Nano</span></td>
                        <td>Laki-laki</td>
                        <td>Beauty</td>
                        <td>Jakarta Selatan</td>
                        <td>23-03-2025</td>
                        <td>
                            <div class="db-actions">
                                <button type="button" class="db-detail-btn">Detail</button>
                                <button type="button" class="db-list-btn" disabled>List Project</button>
                                <button type="button" class="db-add-btn" disabled>Add to Project</button>
                            </div>
                        </td>
                    </tr>

                    <tr
                        data-name="Valerie Liberty"
                        data-platform="Youtube"
                        data-username="valerie.yt"
                        data-followers="-"
                        data-tier="Macro"
                        data-gender="Perempuan"
                        data-category="Fashion"
                        data-location="Bandung"
                        data-date="25-05-2025">

                        <td><strong>Valerie Liberty</strong></td>
                        <td>Youtube</td>
                        <td>valerie.yt</td>
                        <td><span class="db-tier macro">Macro</span></td>
                        <td>Perempuan</td>
                        <td>Fashion</td>
                        <td>Bandung</td>
                        <td>25-05-2025</td>
                        <td>
                            <div class="db-actions">
                                <button type="button" class="db-detail-btn">Detail</button>
                                <button type="button" class="db-list-btn" disabled>List Project</button>
                                <button type="button" class="db-add-btn" disabled>Add to Project</button>
                            </div>
                        </td>
                    </tr>

                    <tr
                        data-name="Valerie Liberty"
                        data-platform="Instagram"
                        data-username="valerie.liberty"
                        data-followers="-"
                        data-tier="Macro"
                        data-gender="Perempuan"
                        data-category="Fashion"
                        data-location="Bandung"
                        data-date="25-05-2025">

                        <td><strong>Valerie Liberty</strong></td>
                        <td>Instagram</td>
                        <td>valerie.liberty</td>
                        <td><span class="db-tier macro">Macro</span></td>
                        <td>Perempuan</td>
                        <td>Fashion</td>
                        <td>Bandung</td>
                        <td>25-05-2025</td>
                        <td>
                            <div class="db-actions">
                                <button type="button" class="db-detail-btn">Detail</button>
                                <button type="button" class="db-list-btn" disabled>List Project</button>
                                <button type="button" class="db-add-btn" disabled>Add to Project</button>
                            </div>
                        </td>
                    </tr>

                    <tr
                        data-name="Guido Guilizzoni"
                        data-platform="Youtube"
                        data-username="guido.tech"
                        data-followers="-"
                        data-tier="Macro"
                        data-gender="Laki-laki"
                        data-category="Tech"
                        data-location="Surabaya"
                        data-date="25-05-2025">

                        <td><strong>Guido Guilizzoni</strong></td>
                        <td>Youtube</td>
                        <td>guido.tech</td>
                        <td><span class="db-tier macro">Macro</span></td>
                        <td>Laki-laki</td>
                        <td>Tech</td>
                        <td>Surabaya</td>
                        <td>25-05-2025</td>
                        <td>
                            <div class="db-actions">
                                <button type="button" class="db-detail-btn">Detail</button>
                                <button type="button" class="db-list-btn" disabled>List Project</button>
                                <button type="button" class="db-add-btn" disabled>Add to Project</button>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>

            <p class="db-empty" id="db-empty" hidden>
                No matching creators found.
            </p>
        </div>
    </section>

    <!-- Talent Detail Modal -->
    <div class="db-modal" id="db-modal" hidden>
        <div class="db-modal-card">

            <div class="db-modal-header">
                <h2>▣ Talent Detail</h2>
                <button type="button" class="db-modal-close" id="db-close">&times;</button>
            </div>

            <div class="db-modal-content">

                <section class="db-main-info">
                    <h3>INFORMASI UTAMA</h3>

                    <div class="db-info-item">
                        <span>Nama Lengkap:</span>
                        <strong id="detail-name">-</strong>
                    </div>

                    <div class="db-info-item">
                        <span>Platform & Username:</span>
                        <strong>
                            <span id="detail-platform">-</span>
                            <span id="detail-username">-</span>
                        </strong>
                    </div>

                    <div class="db-info-columns">
                        <div class="db-info-item">
                            <span>Followers:</span>
                            <strong id="detail-followers">-</strong>
                        </div>
                        <div class="db-info-item">
                            <span>Tier:</span>
                            <strong id="detail-tier">-</strong>
                        </div>
                        <div class="db-info-item">
                            <span>Gender:</span>
                            <strong id="detail-gender">-</strong>
                        </div>
                        <div class="db-info-item">
                            <span>Location:</span>
                            <strong id="detail-location">-</strong>
                        </div>
                    </div>

                    <div class="db-info-item">
                        <span>Category:</span>
                        <strong id="detail-category">-</strong>
                    </div>

                    <div class="db-info-item">
                        <span>Created Date:</span>
                        <strong id="detail-date">-</strong>
                    </div>
                </section>

                <section class="db-contact-info">
                    <h3>CONTACT PERSON (CP)</h3>

                    <div class="db-contact-card">
                        <p>Nama: <strong id="detail-cp">-</strong></p>
                        <p>No HP: <strong id="detail-phone">-</strong></p>
                        <p>Email: <strong id="detail-email">-</strong></p>
                    </div>

                    <h3 class="db-rate-heading">ESTIMASI RATECARD</h3>

                    <div class="db-rate-card">
                        <div>
                            <span>Story Tap Link1:</span>
                            <strong id="detail-rate-storytap">-</strong>
                        </div>
                        <div>
                            <span>Feed1:</span>
                            <strong id="detail-rate-feed">-</strong>
                        </div>
                        <div>
                            <span>Story1:</span>
                            <strong id="detail-rate-story">-</strong>
                        </div>
                    </div>
                </section>

            </div>

            <div class="db-modal-footer">
                <button type="button" id="db-close-footer">Tutup</button>
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('db-filter-form');
    const rows = Array.from(document.querySelectorAll('#db-table-body tr'));
    const count = document.getElementById('db-count');
    const empty = document.getElementById('db-empty');

    function filterTable() {
        const name = document.getElementById('db-name').value.toLowerCase().trim();
        const username = document.getElementById('db-username').value.toLowerCase().trim();
        const platform = document.getElementById('db-platform').value;
        const tier = document.getElementById('db-tier').value;
        const gender = document.getElementById('db-gender').value;
        const category = document.getElementById('db-category').value.toLowerCase().trim();
        const location = document.getElementById('db-location').value.toLowerCase().trim();

        let visible = 0;

        rows.forEach(row => {
            const data = row.dataset;

            const match =
                data.name.toLowerCase().includes(name) &&
                data.username.toLowerCase().includes(username) &&
                (!platform || data.platform === platform) &&
                (!tier || data.tier === tier) &&
                (!gender || data.gender === gender) &&
                data.category.toLowerCase().includes(category) &&
                data.location.toLowerCase().includes(location);

            row.hidden = !match;

            if (match) visible++;
        });

        count.textContent = visible + (visible === 1 ? ' record' : ' records');
        empty.hidden = visible !== 0;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        filterTable();
    });

    document.getElementById('db-reset').addEventListener('click', function () {
        setTimeout(filterTable, 0);
    });

    const modal = document.getElementById('db-modal');

    function closeModal() {
        modal.hidden = true;
    }

    document.querySelectorAll('.db-detail-btn').forEach(button => {
        button.addEventListener('click', function () {
            const row = button.closest('tr');
            const data = row.dataset;

            document.getElementById('detail-name').textContent = data.name;
            document.getElementById('detail-platform').textContent = data.platform;
            document.getElementById('detail-username').textContent = data.username;
            document.getElementById('detail-followers').textContent = data.followers || '-';
            document.getElementById('detail-tier').textContent = data.tier;
            document.getElementById('detail-gender').textContent = data.gender;
            document.getElementById('detail-location').textContent = data.location;
            document.getElementById('detail-category').textContent = data.category;
            document.getElementById('detail-date').textContent = data.date;

            document.getElementById('detail-cp').textContent = data.cp || '-';
            document.getElementById('detail-phone').textContent = data.phone || '-';
            document.getElementById('detail-email').textContent = data.email || '-';

            function rupiah(value) {
                return value
                    ? 'Rp ' + Number(value).toLocaleString('id-ID')
                    : '-';
            }

            document.getElementById('detail-rate-storytap').textContent = rupiah(data.rateStorytap);
            document.getElementById('detail-rate-feed').textContent = rupiah(data.rateFeed);
            document.getElementById('detail-rate-story').textContent = rupiah(data.rateStory);

            modal.hidden = false;
        });
    });

    document.getElementById('db-close').addEventListener('click', closeModal);
    document.getElementById('db-close-footer').addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeModal();
    });

});
</script>

@endsection
