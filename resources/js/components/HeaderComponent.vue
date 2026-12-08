<template>
    <div class="header">
        <a href="" @click.prevent="changePage('Dashboard')">
            <img id="photo1" class="photo" src="/storage/image02.jpg" alt="1" />
            <h1>Корочки.есть</h1>
        </a>
        <div>
            <template v-if="user">
                <span v-if="userInfo?.FIO">{{ userInfo.FIO }}</span>
                <form @submit.prevent="handleLogout" class="form-inline">
                    <button type="submit" class="btn-logout">Выйти</button>
                </form>
            </template>
            <template v-else>
                <a href="" class="btn-create" @click.prevent="changePage('Login')">Войти</a>
                <a href="" class="btn-create" @click.prevent="changePage('Register')">Регистрация</a>
            </template>
        </div>
    </div>
</template>

<script>
export default {
    name: 'HeaderComponent',
    props: ['datasend', 'changeToken', 'user', 'isAdmin', 'logout', 'changePage', 'userInfo'],
    methods: {
        handleLogout() {
            if (this.logout) this.logout();
        },
    },
};
</script>
