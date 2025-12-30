<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue'; // 1. Import computed
import { 
    BookOpen, 
    Folder, 
    LayoutGrid, 
    FileText, 
    PlusCircle, 
    ClipboardCheck, 
    CheckCircle2 
} from 'lucide-vue-next'; // 2. Import new icons
import AppLogo from './AppLogo.vue';

const page = usePage();

// 3. Create a dynamic navigation list based on the user role
const mainNavItems = computed((): NavItem[] => {
    const role = (page.props.auth as any).user.role;
    
    // Everyone sees the Dashboard
    const items: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
    ];

    // Student & Admin: Access to writing and managing their own posts
    if (role === 'student' || role === 'admin') {
        items.push({
            title: 'My Posts',
            href: route('posts.index'),
            icon: FileText,
        });
        items.push({
            title: 'Create New',
            href: route('posts.create'),
            icon: PlusCircle,
        });
    }

    // Editor & Admin: Access to the Review Queue
    if (role === 'editor' || role === 'admin') {
        items.push({
            title: 'Review Queue',
            href: route('posts.index'),
            icon: ClipboardCheck,
        });
    }

    // Moderator & Admin: Access to the Publishing Queue
    if (role === 'moderator' || role === 'admin') {
        items.push({
            title: 'Publishing Queue',
            href: route('posts.index'),
            icon: CheckCircle2,
        });
    }

    return items;
});

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>