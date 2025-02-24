import Api from "@/services/Api";


export async function getNoticeBar() {
    return await Api().get('/notice-bar');
}

export async function saveNoticeBar(payload: NoticeBarData) {
    return await Api().post('/notice-bar', payload);
}

export async function updateNoticeBar(id: number, payload: NoticeBarData) {
    return await Api().put(`/notice-bar/${id}`, payload);
}