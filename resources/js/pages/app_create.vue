<template>
    <div class="form-page">
        <HeaderComponent :datasend="datasend" :changeToken="changeToken" :logout="logout" :user="user" :isAdmin="isAdmin"
            :changePage="changePage" :userInfo="userInfo" />
        <div class="container">
            <div class="form-container">
                <h2>Создание заявки</h2>
                <form @submit.prevent="createApplication">
                    <input type="hidden" name="course_id" :value="course_id" />

                    <label for="date">Дата</label>
                    <input type="date" name="date" id="date" v-model="date" />
                    <div class="error-message" v-if="errors.date">{{ errors.date.join('. ') }}</div>

                    <label for="payment">Способ оплаты</label>
                    <select name="payment" id="payment" v-model="payment">
                        <option value="cash">Наличные</option>
                        <option value="phone">Телефон</option>
                    </select>
                    <div class="error-message" v-if="errors.payment">{{ errors.payment.join('. ') }}</div>

                    <button type="submit">Создать заявку</button>
                </form>
                <a href="" class="btn-back" @click.prevent="changePage('Dashboard')">Назад</a>
            </div>
        </div>
    </div>
</template>

<script>
import HeaderComponent from '../components/HeaderComponent.vue';
export default {
    name: 'app_create',
    props: ['datasend', 'changePage', 'changeToken', 'user', 'isAdmin', 'storage', 'userInfo', 'logout', 'pageId'],
    data() {
        return {
            course_id: this.pageId,
            date: null,
            payment: 'cash',
            errors: {},
        };
    },
    components: { HeaderComponent },
    methods: {
        createApplication() {
            let formdata = new FormData();
            if (this.course_id) formdata.append('course_id', this.course_id);
            if (this.date) formdata.append('date', this.date);
            if (this.payment) formdata.append('payment', this.payment);
            this.datasend('application/store', 'POST', formdata)
                .then((result) => {
                    console.log(result);
                    if (result.errors) {
                        this.errors = result.errors;
                    } else {
                        this.changePage('Dashboard');
                    }
                });
        },

    },
};
</script>
