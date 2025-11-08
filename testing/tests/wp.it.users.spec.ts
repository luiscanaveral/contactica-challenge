import { test, expect } from "@playwright/test"
import axios from 'axios'

test.beforeAll(async ({ playwright }) => {

})

const API_BASE_URL = 'http://localhost:8080/wp-json/external/v1'

test.describe(`User API Integration Tests`, {tag:["@integration-test"]}, () => {  
    test(`should get users list successfully`, async () => {    
        const response = await axios.get('http://localhost:8080/wp-json/external/v1/users')
        expect(response.status).toBe(200)
        expect(response.data).toBeInstanceOf(Array)
    })
    test(`should get user with id 1`, async () => {    
        const response = await axios.get('http://localhost:8080/wp-json/external/v1/users/1')
        expect(response.status).toBe(200)
        expect(response.data).toHaveProperty('id', 1)
    })
    test(`should updates a user with id 1`, async () => {    
        const payload = {
            email: "admin2@example.com",
            username: "admin",
        }
        const response = await axios.put('http://localhost:8080/wp-json/external/v1/users/1',payload)
        expect(response.status).toBe(200)
        expect(response.data).toHaveProperty('user_id', '1')
        expect(response.data).toHaveProperty('updated', true)
    })

    test(`should creates a new user successfully`, async () => {  
        const callTime = (new Date).getTime() 
        const payload = {
            email: `luiscarloscanaveral${callTime}@gmail.com`,
            username: `lcanaveral${callTime}`,
        }
        const response = await axios.post('http://localhost:8080/wp-json/external/v1/users',payload)
        expect(response.status).toBe(200)
        expect(response.data).toHaveProperty('created', true)
    })
})

