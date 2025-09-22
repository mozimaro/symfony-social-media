const createPostService = async (data) => {
    try {
        const formData = new FormData();
        formData.append("title", data.title);
        formData.append("description", data.description);
        formData.append("image", data.image[0]);
        // Cookies.set("token", response.data.data.token, {
        //     path: "/",
        //     secure: true,
        //     sameSite: "strict",
        // });

        // const token = Cookies.get("token");
        // console.log("token", token);
        // const headers = {
        //     authorization: `Bearer ${token}`,
        // };

        return await axios.post(`/posts`, formData);
    } catch (error) {
        throw error;
    }
};
