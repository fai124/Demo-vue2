<template>
    <div class="form-page">
        <HeaderComponent :datasend="datasend" :changeToken="changeToken" :logout="logout" :user="user" :isAdmin="isAdmin"
            :changePage="changePage" :userInfo="userInfo" />
        <div class="container">
            <div class="form-container">
                <h2>Создание заявки</h2>
                <form @submit.prevent="createApplication">

                    <input type="hidden" name="course_id" :value="pageId" />

                    <div class="selected-course">
                        <span>Курс:</span> {{ selectedCourseName }}
                    </div>

                    <label for="date">Дата</label>
                    <input type="date" name="date" id="date" v-model="date" />
                    <div class="error-message" v-if="errors.date">{{ errors.date.join('. ') }}</div>

                    <label for="payment">Способ оплаты</label>
                    <select name="payment" id="payment" v-model="payment">
                        <option value="cash">Наличные</option>
                        <option value="sbp">СБП</option>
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
            date: null,
            payment: 'cash',
            courses: [],
            selectedCourseName: '',
            errors: {},
        };
    },
    components: { HeaderComponent },
    mounted() {
        this.getCourses();
    },
    methods: {
        getCourses() {
            this.datasend('courses').then((result) => {
                if (Array.isArray(result)) {
                    this.courses = result.filter(c => c.name && !c.name.includes('удален'));
                    const course = this.courses.find(c => c.id == this.pageId);
                    if (course) {
                        this.selectedCourseName = course.name;
                    }
                }
            });
        },
        createApplication() {
            let formdata = new FormData();
            if (this.pageId) formdata.append('course_id', this.pageId);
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
