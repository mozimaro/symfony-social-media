const registerService = async (data) => {
    try {
        const response = await axios.post(`/register`, data, {
            headers: {
                "Content-Type": "application/json",
            },
        });
        return response;
    } catch (error) {
        throw error;
    }
};

const loginService = async (data) => {
    try {
        const response = await axios.post(`/login`, data, {
            headers: {
                "Content-Type": "application/json",
            },
        });
        return response;
    } catch (error) {
        throw error;
    }
};

const logoutService = async () => {
    try {
        const data = {};
        const token = Cookies.get("token");

        const headers = {
            authorization: `Bearer ${token}`,
        };
        const response = await axios.post(`/logout`, data, {
            headers,
        });
        return response;
    } catch (error) {
        throw error;
    }
};
