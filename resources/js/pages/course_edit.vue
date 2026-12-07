<template>
    <div class="form-page">
        <HeaderComponent :datasend="datasend" :changeToken="changeToken" :logout="logout" :user="user" :isAdmin="isAdmin"
            :changePage="changePage" :userInfo="userInfo" />
        <div class="container">
            <div class="form-container">
                <h2>Редактирование курса</h2>
                <form @submit.prevent="editCourse">
                    <label for="name">Название курса</label>
                    <input type="text" name="name" id="name" v-model="name" />
                    <div class="error-message" v-if="errors.name">{{ errors.name.join('. ') }}</div>

                    <label for="description">Описание</label>
                    <textarea name="description" id="description" v-model="description"></textarea>
                    <div class="error-message" v-if="errors.description">{{ errors.description.join('. ') }}</div>

                    <button type="submit">Сохранить</button>
                </form>
                <a href="" class="btn-back" @click.prevent="changePage('Dashboard')">Назад</a>
            </div>
        </div>
    </div>
</template>

<script>
import HeaderComponent from '../components/HeaderComponent.vue';
export default {
    name: 'course_edit',
    props: ['datasend', 'changePage', 'changeToken', 'user', 'isAdmin', 'storage', 'pageId', 'userInfo', 'logout'],
    data() {
        return {
            course: null,
            name: null,
            description: null,
            errors: {},
        };
    },
    components: { HeaderComponent },
    mounted() {
        this.getCourse();
    },
    methods: {
        getCourse() {
            this.datasend('course/' + this.pageId).then((result) => {
                this.course = result;
                this.name = result.name;
                this.description = result.description;
            });
        },
        editCourse() {
            let formdata = new FormData();
            if (this.name) formdata.append('name', this.name);
            if (this.description) formdata.append('description', this.description);
            this.datasend('course/' + this.pageId, 'POST', formdata)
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
