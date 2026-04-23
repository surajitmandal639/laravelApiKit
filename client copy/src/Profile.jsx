import { useEffect, useState } from "react";
import API from "./api";

export default function Profile() {
  const [user, setUser] = useState(null);

  useEffect(() => {
    API.get("/me")
      .then((res) => setUser(res.data))
      .catch((err) => console.log(err));
  }, []);

  return (
    <div>
      <h2>Profile</h2>
      {user && (
        <>
          <p>Name: {user.name}</p>
          <p>Email: {user.email}</p>
        </>
      )}
    </div>
  );
}