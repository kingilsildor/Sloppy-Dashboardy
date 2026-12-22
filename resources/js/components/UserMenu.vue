<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuPortal,
    DropdownMenuRoot,
    DropdownMenuTrigger,
} from 'reka-ui';
import { computed } from 'vue';
import { getInitials } from '@/composables/useInitials';
import { logout } from '@/routes';
import { index as calendars } from '@/routes/calendars';
import { index as goals } from '@/routes/goals';
import { index as plants } from '@/routes/plants';
import { index as points } from '@/routes/points';
import { edit } from '@/routes/profile';
import { index as recipes } from '@/routes/recipes';
import { index as rooms } from '@/routes/rooms';
import { index as skills } from '@/routes/skills';
import { index as tasks } from '@/routes/tasks';
import { index as timers } from '@/routes/timers';
import { index as todos } from '@/routes/todos';
import { index as waste } from '@/routes/waste';

const page = usePage();
const user = computed(() => page.props.auth.user);

const submitLogout = () => {
    router.flushAll();
    router.post(logout());
};
</script>

<template>
    <DropdownMenuRoot v-if="user">
        <DropdownMenuTrigger
            class="user-menu__trigger"
            :aria-label="$t('nav.userMenu', { name: user.name })"
        >
            {{ getInitials(user.name) }}
        </DropdownMenuTrigger>

        <DropdownMenuPortal>
            <DropdownMenuContent
                class="menu menu--columns"
                align="end"
                :side-offset="8"
            >
                <p class="user-menu__name">{{ user.name }}</p>

                <DropdownMenuItem as-child>
                    <Link :href="calendars()" class="menu__item">
                        {{ $t('nav.calendars') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="tasks()" class="menu__item">
                        {{ $t('nav.tasks') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="rooms()" class="menu__item">
                        {{ $t('nav.rooms') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="todos()" class="menu__item">
                        {{ $t('nav.todos') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="recipes()" class="menu__item">
                        {{ $t('nav.recipes') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="timers()" class="menu__item">
                        {{ $t('nav.timers') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="plants()" class="menu__item">
                        {{ $t('nav.plants') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="waste()" class="menu__item">
                        {{ $t('nav.waste') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="points()" class="menu__item">
                        {{ $t('nav.points') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="goals()" class="menu__item">
                        {{ $t('nav.goals') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="skills()" class="menu__item">
                        {{ $t('nav.skills') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem as-child>
                    <Link :href="edit()" class="menu__item">
                        {{ $t('nav.settings') }}
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuItem class="menu__item" @select="submitLogout">
                    {{ $t('nav.logout') }}
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenuPortal>
    </DropdownMenuRoot>
</template>

<style lang="scss">
@use 'mixins';

.user-menu {
    &__trigger {
        width: 45px;
        height: 45px;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: var(--color-accent);
        color: var(--color-on-accent);
        font-size: var(--text-sm);
        font-weight: 600;
        cursor: pointer;

        @include mixins.focus-ring;

        &:active {
            background: var(--color-accent-strong);
        }
    }

    &__name {
        grid-column: 1 / -1;
        padding: 8px 12px;
        overflow: hidden;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>
