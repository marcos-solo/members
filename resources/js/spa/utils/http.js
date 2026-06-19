export function csrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]')
    return meta ? meta.content : ''
}

export async function fetchJson(url, options = {}) {
    const headers = {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...options.headers,
    }

    const response = await fetch(url, {
        credentials: 'same-origin',
        ...options,
        headers,
    })

    if (!response.ok) {
        const contentType = response.headers.get('content-type') || ''
        const body = contentType.includes('application/json') ? await response.json() : await response.text()
        throw new Error(body?.message || response.statusText || 'Request failed')
    }

    return response.json()
}
