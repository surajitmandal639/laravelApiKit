const BASE_URL = "http://127.0.0.1:8000/api/v1";

const baseRequest = async (endpoint, options = {}) => {
  const token = localStorage.getItem("token");

  const headers = {
    "Content-Type": "application/json",
    Accept: "application/json",
    ...options.headers,
  };

  if (token) {
    headers["Authorization"] = `Bearer ${token}`;
  }

  const config = {
    ...options,
    headers,
  };

  try {
    const response = await fetch(`${BASE_URL}${endpoint}`, config);

    // 1. 401 Handle kora
    if (response.status === 401) {
      localStorage.removeItem("token");
      window.location.href = "/login";
      return null;
    }

    // 2. Body check kora (karon delete ba empty response-e json() error dite pare)
    const contentType = response.headers.get("content-type");
    let data = null;
    if (contentType && contentType.includes("application/json")) {
      data = await response.json();
    }

    // 3. Status check kora
    if (!response.ok) {
      // Server error message thakle ota throw korbe, naile default text
      throw new Error(data?.message || `Error: ${response.status} ${response.statusText}`);
    }

    return data; 
  } catch (error) {
    console.error("API Fetch Error:", error.message);
    throw error;
  }
};

const API = {
  get: (endpoint, options = {}) => 
    baseRequest(endpoint, { ...options, method: "GET" }),

  // Body pathale automatic stringify hobe
  post: (endpoint, body, options = {}) => 
    baseRequest(endpoint, { 
      ...options, 
      method: "POST", 
      body: body ? JSON.stringify(body) : undefined 
    }),

  put: (endpoint, body, options = {}) => 
    baseRequest(endpoint, { 
      ...options, 
      method: "PUT", 
      body: body ? JSON.stringify(body) : undefined 
    }),

  patch: (endpoint, body, options = {}) => 
    baseRequest(endpoint, { 
      ...options, 
      method: "PATCH", 
      body: body ? JSON.stringify(body) : undefined 
    }),

  delete: (endpoint, options = {}) => 
    baseRequest(endpoint, { ...options, method: "DELETE" }),
};

export default API;
