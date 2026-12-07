<template>
    <div class="dashboard-page">
        <HeaderComponent :datasend="datasend" :changeToken="changeToken" :logout="logout" :user="user" :isAdmin="isAdmin"
            :changePage="changePage" :userInfo="userInfo" />

        <div class="container">
            <!-- Slider -->
            <div class="slider-container" ref="sliderContainer">
                <div class="slider-wrapper">
                    <div class="slider-track" :style="{ transform: `translateX(-${slideIndex * 100}%)` }">
                        <div class="slider-slide" v-for="(slide, index) in slides" :key="index">
                            <img :src="slide.image" :alt="slide.alt" />
                            <div class="slide-content">
                                <h2>{{ slide.title }}</h2>
                                <p>{{ slide.description }}</p>
                            </div>
                        </div>
                    </div>
                    <button class="slider-btn prev" @click="changeSlide(-1)">&#10094;</button>
                    <button class="slider-btn next" @click="changeSlide(1)">&#10095;</button>
                    <div class="slider-dots">
                        <span class="dot" :class="{ active: slideIndex === i }" v-for="(slide, i) in slides" :key="i"
                            @click="currentSlide(i)"></span>
                    </div>
                </div>
            </div>

            <div class="welcome">
                <h2 v-if="user">Добро пожаловать, {{ userInfo.FIO }}!</h2>
                <h2 v-else>Корочки.есть</h2>

                <div v-if="user && !isAdmin" class="welcome-actions">
                    <a href="" class="btn-create" @click.prevent="changePage('app_my')">Мои заявки</a>
                </div>

                <div v-if="user && isAdmin" class="welcome-actions">
                    <a href="" class="btn-create" @click.prevent="changePage('course_create')">Создать курс</a>
                    <a href="" class="btn-create" @click.prevent="changePage('app_admin')">Панель администратора</a>
                </div>
            </div>

            <div class="courses">
                <h3>Курсы</h3>
                <div class="room-card" v-for="course in courses" :key="course.id">
                    <div class="room-info">
                        <a href="" class="room-link" @click.prevent="changePage('course_show', course.id)">{{ course.name }}</a>
                        <p>{{ course.description }}</p>
                        <div v-if="user && isAdmin">
                            <a href="" class="btn-booking" @click.prevent="changePage('course_edit', course.id)">Редактировать</a>
                        </div>
                        <div v-else-if="user">
                            <a href="" class="btn-booking" @click.prevent="changePage('app_create', course.id)">Записаться</a>
                        </div>
                    </div>
                    <div v-if="user && isAdmin">
                        <form @submit.prevent="deleteCourse(course.id)" class="form-inline">
                            <button type="submit" class="btn-delete">Удалить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import HeaderComponent from '../components/HeaderComponent.vue';
export default {
    name: 'Dashboard',
    props: ['datasend', 'changePage', 'changeToken', 'user', 'isAdmin', 'storage', 'userInfo', 'logout'],
    components: { HeaderComponent },
    data() {
        return {
            courses: [],
            slideIndex: 0,
            slideInterval: null,
            slides: [
                {
                    image: '/storage/slider/slide1.svg',
                    alt: 'Слайд 1',
                    title: 'Получите новую профессию',
                    description: 'Программы дополнительного профессионального образования'
                },
                {
                    image: '/storage/slider/slide2.svg',
                    alt: 'Слайд 2',
                    title: 'Квалифицированные преподаватели',
                    description: 'Обучение от практикующих специалистов'
                },
                {
                    image: '/storage/slider/slide3.svg',
                    alt: 'Слайд 3',
                    title: 'Удобный формат обучения',
                    description: 'Выберите удобное время начала курса'
                },
                {
                    image: '/storage/slider/slide4.svg',
                    alt: 'Слайд 4',
                    title: 'Диплом государственного образца',
                    description: 'После завершения обучения'
                }
            ]
        };
    },
    mounted() {
        this.getCourses();
        this.startInterval();
    },
    beforeUnmount() {
        if (this.slideInterval) {
            clearInterval(this.slideInterval);
        }
    },
    methods: {
        getCourses() {
            this.datasend('courses').then((result) => {
                if (Array.isArray(result)) {
                    this.courses = result.filter(c => c.name && !c.name.includes('удален'));
                }
            });
        },
        deleteCourse(id) {
            if (confirm('Удалить курс?')) {
                this.datasend('course/' + id, 'DELETE').then(() => {
                    this.getCourses();
                });
            }
        },
        changeSlide(n) {
            this.slideIndex += n;
            if (this.slideIndex >= this.slides.length) this.slideIndex = 0;
            if (this.slideIndex < 0) this.slideIndex = this.slides.length - 1;
            this.resetInterval();
        },
        currentSlide(index) {
            this.slideIndex = index;
            this.resetInterval();
        },
        startInterval() {
            this.slideInterval = setInterval(() => {
                this.slideIndex++;
                if (this.slideIndex >= this.slides.length) this.slideIndex = 0;
            }, 3000);
        },
        resetInterval() {
            clearInterval(this.slideInterval);
            this.startInterval();
        },
    },
};
</script>
