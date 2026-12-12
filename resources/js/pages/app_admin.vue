<template>
    <div class="form-page">
        <HeaderComponent :datasend="datasend" :changeToken="changeToken" :logout="logout" :user="user" :isAdmin="isAdmin"
            :changePage="changePage" :userInfo="userInfo" />
        <div class="container">
            <div class="page-title">
                <h2>Управление заявками</h2>
            </div>

            <!-- Filter -->
            <div class="admin-filters">
                <select v-model="filterStatus" @change="filterApplications">
                    <option value="">Все статусы</option>
                    <option value="new">Новая</option>
                    <option value="studying">Идет обучение</option>
                    <option value="completed">Обучение завершено</option>
                </select>
            </div>

            <table class="bookings-table" v-if="applications.length > 0">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Пользователь</th>
                        <th>Логин</th>
                        <th>Курс</th>
                        <th>Дата начала</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Комментарий</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(application, index) in applications" :key="application.id">
                        <td>{{ index + 1 }}</td>

                        <td>{{ application.user.FIO }}</td>

                        <td>{{ application.user.login }}</td>

                        <td>{{ application.course?.name }}</td>

                        <td>{{ formatDate(application.date) }}</td>

                        <td>{{ application.payment == 'cash' ? 'Наличные' : 'Телефон' }}</td>

                        <td>
                            <form @submit.prevent="updateStatus(application)" class="status-form">
                                <select v-model="application.status" class="status-select">
                                    <option value="new">Новая</option>
                                    <option value="studying">Идет обучение</option>
                                    <option value="completed">Обучение завершено</option>
                                </select>
                                <button type="submit" class="btn-submit">Изменить статус</button>
                            </form>
                        </td>

                        <td>{{ application.comment || '—' }}</td>
                    </tr>
                </tbody>
            </table>

            <div v-else class="empty-state">
                <p>Заявок пока нет</p>
            </div>

            <!-- Pagination -->
            <div class="pagination" v-if="pagination.last_page > 1">
                <button class="pagination-btn" :disabled="pagination.current_page === 1"
                    @click="goToPage(pagination.current_page - 1)">
                    ← Назад
                </button>
                <span class="pagination-info">Страница {{ pagination.current_page }} из {{ pagination.last_page }}</span>
                <button class="pagination-btn" :disabled="pagination.current_page === pagination.last_page"
                    @click="goToPage(pagination.current_page + 1)">
                    Вперед →
                </button>
            </div>

            <p class="link"><a href="" @click.prevent="changePage('Dashboard')">На главную</a></p>
        </div>
    </div>
</template>

<script>
import HeaderComponent from '../components/HeaderComponent.vue';
export default {
    name: 'app_admin',
    props: ['datasend', 'changePage', 'changeToken', 'user', 'isAdmin', 'storage', 'userInfo', 'logout'],
    data() {
        return {
            applications: [],
            filterStatus: '',
            pagination: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
                total: 0,
            }
        };
    },
    components: { HeaderComponent },
    mounted() {
        this.getApplications();
    },
    methods: {
        getApplications(page = 1) {
            let url = 'application/admin?page=' + page;
            if (this.filterStatus) {
                url += '&status=' + this.filterStatus;
            }
            this.datasend(url).then((result) => {
                this.applications = result.data;
                this.pagination = {
                    current_page: result.current_page,
                    last_page: result.last_page,
                    per_page: result.per_page,
                    total: result.total,
                };
            });
        },
        filterApplications() {
            this.getApplications(1);
        },
        goToPage(page) {
            this.getApplications(page);
        },
        updateStatus(application) {
            let formdata = new FormData();
            if (application.status) formdata.append('status', application.status);
            this.datasend('application/' + application.id + '/status', 'POST', formdata)
                .then(() => {
                    this.getApplications(this.pagination.current_page);
                });
        },

        formatDate(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            return day + '.' + month + '.' + year;
        },
    },
};
</script>
