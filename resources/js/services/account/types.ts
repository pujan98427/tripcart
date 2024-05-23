export type Profile = {
    id: number|null;
    avatar: string;
    username: string;
    firstName: string;
    lastName: string;
    email: string;
    bio: string;
    timezone: string;
    facebookLink: string;
    instagramLink: string;
    linkedinLink: string;
    twitterLink: string;
    youtubeLink: string;
}

export type UpdateProfileRequest = {
    id: number
}
