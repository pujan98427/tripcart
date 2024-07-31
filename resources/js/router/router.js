import { createRouter, createWebHistory } from "vue-router";
import routes from "./routes";

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        }  else {
            return { top: 0 };
        }
    }
});

router.beforeEach(async (to, from, next) => {
    document.title = `Travel Engine - ${to.meta.title}`;
    const trialRemainingDays = JSON.parse(localStorage.getItem("trialRemainingDays"));
    const isSubscribed = JSON.parse(localStorage.getItem("isSubscribed"));
    if(!trialRemainingDays && !isSubscribed && !['login','plans','register', 'verify-email','forget-password','password-notification'].includes(to.name.trim())){
        // if(trialRemainingDays==null && isSubscribed==null){
        //     window.location.reload();
        // }
        next({
            name: 'plans'
        });
    }
    next();
});


export default router;