<template>
    <div class="form-page">
        <HeaderComponent :datasend="datasend" :changeToken="changeToken" :logout="logout" :user="user" :isAdmin="isAdmin"
            :changePage="changePage" :userInfo="userInfo" />
        <div class="container">
            <h2>Мои заявки</h2>

            <table class="bookings-table" v-if="applications.length > 0">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Курс</th>
                        <th>Дата</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Комментарий</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(application, index) in applications" :key="application.id">
                        <td>{{ index + 1 }}</td>
                        <td>{{ application.course?.name }}</td>
                        <td>{{ formatDate(application.date) }}</td>
                        <td>{{ application.payment == 'cash' ? 'Наличные' : 'Телефон' }}</td>
                        <td>{{ application.status }}</td>
                        <td>
                            <template v-if="application.status == 'completed'">
                                <template v-if="!application.comment">
                                    <form @submit.prevent="review(application)" class="review-form">
                                        <input type="text" v-model="reviewText" placeholder="Оставьте отзыв" class="review-input" />
                                        <button type="submit" class="btn-small">Отправить</button>
                                    </form>
                                </template>
                                <template v-else>
                                    {{ application.comment }}
                                </template>
                            </template>
                            <template v-else>-</template>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div v-else class="empty-state">
                <p>У вас пока нет заявок</p>
            </div>

            <a href="" class="btn-back" @click.prevent="changePage('Dashboard')">Назад</a>
        </div>
    </div>
</template>

<script>
import HeaderComponent from '../components/HeaderComponent.vue';
export default {
    name: 'app_my',
    props: ['datasend', 'changePage', 'changeToken', 'user', 'isAdmin', 'storage', 'userInfo', 'logout'],
    data() {
        return {
            applications: [],
            reviewText: '',
        };
    },
    components: { HeaderComponent },
    mounted() {
        this.getApplications();
    },
    methods: {
        getApplications() {
            this.datasend('application/my').then((result) => {
                this.applications = result;
            });
        },
        review(application) {
            let formdata = new FormData();
            if (this.reviewText) formdata.append('comment', this.reviewText);
            this.datasend('application/' + application.id + '/review', 'POST', formdata)
                .then(() => {
                    this.reviewText = '';
                    this.getApplications();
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
