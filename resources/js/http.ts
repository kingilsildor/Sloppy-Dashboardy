export async function getJson<Data>(url: string): Promise<Data> {
    const response = await fetch(url, {
        headers: { Accept: 'application/json' },
    });

    if (response.status === 401) {
        window.location.reload();
    }

    if (!response.ok) {
        throw new Error(`Request failed with status ${response.status}`);
    }

    return (await response.json()) as Data;
}
